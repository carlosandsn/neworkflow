# Diretrizes para desenvolvimento de plugin GLPI

Consulta inicial: 2026-06-17  
Fontes principais: documentacao oficial de desenvolvedor GLPI/Teclib', catalogo de plugins GLPI e esqueleto oficial `pluginsGLPI/empty`.

## 1. Principios de projeto

- Um plugin existe para adicionar funcionalidades ao nucleo do GLPI, instalado como subdiretorio em `plugins/` ou, quando vindo do marketplace, em `marketplace/`.
- O diretorio tecnico do plugin deve ser estavel. Depois de publicado, nao deve mudar, pois ele entra em nomes de funcoes, namespace, tabelas, chaves de configuracao, URLs e metadata.
- Para maximizar compatibilidade com o Marketplace, o nome tecnico deve ser minusculo, alfanumerico, sem espacos, acentos, hifen ou underscore. Exemplo: `oauthimap`.
- A versao do plugin deve seguir versionamento semantico sempre que possivel.
- O projeto deve ter `README.md`, `LICENSE`, changelog, arquivo XML de catalogo e uma logo quando houver intencao de publicacao.

## 2. Estrutura recomendada

Base moderna para um plugin novo:

```text
pluginname/
  setup.php
  hook.php
  README.md
  LICENSE
  CHANGELOG.md
  plugin.xml
  src/
  src/Controller/
  front/
  ajax/
  templates/
  locale/ ou locales/
  tests/
  tools/
  public/ ou js/css conforme necessidade
  composer.json
```

Diretrizes:

- Usar `src/` com autoload PSR-4 para novas classes. Evitar `inc/`, que e o padrao legado.
- Namespace das classes: `GlpiPlugin\Pluginname`, com subnamespaces conforme pastas. Exemplo: `GlpiPlugin\Pluginname\Controller`.
- `front/` fica para paginas PHP exibidas ao usuario e fluxos CRUD tradicionais.
- `templates/` fica para Twig. Em controllers ou renderizacao via GLPI, usar o prefixo `@pluginname`.
- Scripts de ferramentas ficam em `tools/`.
- Arquivos gerados pelo plugin nao devem ser escritos dentro do proprio diretorio do plugin. Usar `GLPI_PLUGIN_DOC_DIR/{plugin_name}`, que resolve para `files/_plugins/{plugin_name}` em instalacoes comuns.

## 3. Arquivos obrigatorios

`setup.php` deve declarar o ciclo de inicializacao:

- Constante de versao, por exemplo `PLUGINNAME_VERSION`.
- `plugin_init_pluginname()`: registra hooks, classes, menus, assets, tabs, notificacoes e paths stateless.
- `plugin_version_pluginname()`: retorna nome, versao, autor, licenca, homepage e requisitos.
- `plugin_pluginname_check_prerequisites()`: validacoes manuais, quando necessario.
- `plugin_pluginname_check_config($verbose = false)`: estado de configuracao.
- `plugin_pluginname_options()`: opcoes como desabilitar autoinstalacao automatica.

`hook.php` deve concentrar hooks chamados pelo GLPI, especialmente:

- `plugin_pluginname_install()`: cria tabelas, configura valores iniciais, registra acoes automaticas.
- `plugin_pluginname_uninstall()`: remove tabelas e dados do plugin, configuracoes, arquivos gerados e objetos relacionados.

## 4. Requisitos e compatibilidade

No retorno de `plugin_version_pluginname()`, declarar `requirements`:

- `glpi.min`, `glpi.max`, `glpi.dev`, parametros obrigatorios e plugins dependentes.
- `php.min`, `php.max`, parametros de `ini_get()` e extensoes.
- Para extensoes PHP, declarar se sao obrigatorias e, quando aplicavel, classe ou funcao para verificar.

Notas de decisao:

- Controllers de plugin exigem GLPI 11 ou superior.
- Se precisarmos suportar GLPI 10, preferir `front/*.php` e `front/*.form.php` para telas e CRUD.
- Em GLPI anterior a 11.0.7, rotas de controller com metodos diferentes de `GET` tiveram problema documentado. Para compatibilidade ampla em GLPI 11.0.0 a 11.0.6, incluir `GET` e validar o metodo real dentro do controller.

## 5. Banco de dados

Regras essenciais:

- Nunca alterar tabelas do nucleo do GLPI.
- Criar apenas tabelas proprias do plugin, com prefixo `glpi_plugin_pluginname_`.
- Criacao, atualizacao e remocao de tabelas pertencem ao ciclo de instalacao, atualizacao e desinstalacao em `hook.php`.
- Usar a classe `Migration` do GLPI para evoluir schema, adicionar/remover campos e indices.
- Usar `CommonDBTM` e classes comuns do framework para objetos persistentes.
- Para consultas, preferir `$DB->request()` e query builder. O Marketplace indica evitar SQL bruto, obrigatorio a partir do GLPI 11.
- Se dados sensiveis forem criptografados, registrar campos/configuracoes em hooks como `secured_fields` ou `secured_configs`, para suportar troca de chave criptografica.

## 6. Objetos, CRUD e busca

Para um objeto persistente:

- Classe em `src/ObjectName.php`, estendendo `CommonDBTM`, `CommonDropdown` ou outra classe base apropriada.
- Lista em `front/objectname.php`, normalmente usando `Search::show(ObjectName::class)`.
- Formulario e acoes em `front/objectname.form.php`, usando `add`, `update`, `delete`, `purge`, `restore` e verificacoes de permissao.
- Renderizacao de formulario preferencialmente via Twig (`TemplateRenderer`) e macros do GLPI.

Busca:

- Implementar `rawSearchOptions()` quando o objeto precisar aparecer no motor de busca.
- IDs de search options devem ser absolutamente unicos para o itemtype.
- Para acrescentar colunas de busca a objetos core, usar hook apropriado e evitar colisao de IDs.
- Preferencias globais de display podem ser criadas/removidas no install/uninstall quando fizer sentido.

## 7. Menus, abas e integracao visual

Menus:

- Registrar entrada via `$PLUGIN_HOOKS[Hooks::MENU_TOADD]['pluginname']`.
- Implementar `getMenuName()` e `getMenuContent()` no itemtype quando houver entrada navegavel.
- O menu fica em sessao; em desenvolvimento, pode ser necessario relogar ou usar modo debug para ver alteracoes.

Abas:

- Para abas em objetos core, registrar a classe com `Plugin::registerClass(..., ['addtabon' => [...]])`.
- Implementar `getTabNameForItem()` e `displayTabContentForItem()`.
- Para abas em objetos do plugin, usar `defineTabs()` e `addStandardTab()`.
- Para historico e notas, usar integracoes padrao como `Log` e `Notepad` quando aplicavel.

Hooks de display:

- `pre_item_form`, `post_item_form`, `pre_show_item`, `post_show_item`, `pre_show_tab`, `post_show_tab` permitem inserir conteudo em telas do GLPI.
- Callbacks de display recebem normalmente um array com `item` e `options`.

## 8. Hooks e eventos

Hooks sao declarados em `$PLUGIN_HOOKS` dentro de `plugin_init_pluginname()`.

Tipos principais:

- Hooks sem parametros, como tela central, login, troca de entidade/perfil.
- Hooks com item, como `pre_item_add`, `item_add`, `pre_item_update`, `item_update`, `pre_item_delete`, `item_delete`, `pre_item_purge`, `item_purge`, `item_restore`.
- Hooks com array de parametros, como hooks de formulario e abas.
- Hooks automaticos baseados em funcoes com nome `plugin_{plugin_name}_{hook_name}`.

Cuidados:

- Em hooks `pre_*`, o plugin pode bloquear operacoes limpando/modificando `$item->input` e exibindo mensagem ao usuario.
- Hooks recebem objetos por referencia; mudancas no item podem afetar o fluxo do core.
- Para menus, dashboards, assets, CSS/JS e notificacoes, preferir constantes de `Glpi\Plugin\Hooks` quando disponiveis.

## 9. Controllers e rotas

Para GLPI 11+:

- Controllers ficam em `src/Controller/`.
- Namespace: `GlpiPlugin\Pluginname\Controller`.
- Estender `Glpi\Controller\AbstractController` ou implementar `Glpi\DependencyInjection\PublicService`.
- Usar atributo `Route`.
- Retornar `Symfony\Component\HttpFoundation\Response`.
- Rotas sao prefixadas automaticamente por `/plugins/pluginname/`.
- Renderizar templates com `@pluginname/path/template.html.twig`.

Acesso publico:

- Para pagina publica com sessao opcional, usar `SecurityStrategy(Firewall::STRATEGY_NO_CHECK)`.
- Para endpoint sem sessao, registrar path stateless com `SessionManager::registerPluginStatelessPath()`.

## 10. Permissoes e seguranca

Regras minimas:

- Todo arquivo `front/` e `ajax/` deve validar sessao, ativacao do plugin e permissao apropriada.
- Usar `Session::haveRight()`, `Session::checkRight()`, `Session::haveRightsAnd()` e `Session::haveRightsOr()` conforme o caso.
- Classes que herdam `CommonDBTM` devem declarar ou respeitar `$rightname`.
- Para direitos customizados, criar classe de perfil do plugin e registrar/gerenciar direitos durante install/uninstall.
- Formularios devem usar protecao CSRF quando aplicavel.
- O plugin pode ser recusado no Marketplace se tiver backdoors, falhas obvias de seguranca, falta de verificacao de permissao ou uso inadequado de SQL bruto.

## 11. Configuracao

Opcoes simples podem ficar em `glpi_configs` com contexto `plugin:pluginname`.

Padrao recomendado:

- Classe `src/Config.php` estendendo `\Config`.
- Aba em `Setup > General` quando fizer sentido.
- Template Twig em `templates/config.html.twig`.
- Criar valores default no install com `Config::setConfigurationValues()`.
- Remover configuracoes no uninstall com `Config->deleteByCriteria(['context' => 'plugin:pluginname'])`.

## 12. Assets, JavaScript, CSS e Vue

- Registrar CSS e JS via hooks `ADD_CSS` e `ADD_JAVASCRIPT`.
- Caminhos sao relativos ao diretorio publico do plugin.
- Evitar carregar scripts em todas as paginas sem necessidade; filtrar por URL/contexto em `plugin_init_pluginname()`.
- GLPI detecta versoes minificadas quando o arquivo `.min.js` ou `.min.css` existe ao lado do original.
- Para Vue, nao empacotar Vue novamente. Usar `externals` apontando para `window._vue` e registrar componentes em `window.Vue.components`.
- Componentes Vue do plugin devem ficar sob caminho que evite colisao, como `js/src/Plugin/Pluginname/Component.vue`.

## 13. Notificacoes

O GLPI possui modos nativos `email` e `ajax`; plugins podem criar modos adicionais.

Para notificacoes de itemtype:

- Criar `NotificationTarget...` para eventos e dados de template.
- Registrar o itemtype com `Plugin::registerClass(..., ['notificationtemplates_types' => true])`.
- Disparar com `NotificationEvent::raiseEvent($event, $item)`.

Para modo novo de notificacao:

- Registrar modo em `Notification_NotificationTemplate::registerMode()`.
- Criar configuracao `notifications_MODE`.
- Implementar classes de setting e event, incluindo metodos de alvo, dados de admin, cron e envio.
- Usar `QueueNotification` como mecanismo normal de fila.

## 14. Acoes automaticas e tarefas

- GLPI tem scheduler proprio; plugins podem registrar tarefas automaticas.
- Implementar `cronInfo($name)` e `cronActionName($task = null)` no itemtype.
- Registrar no install com `CronTask::register()`.
- O GLPI remove tarefas do plugin ao limpar/desinstalar o plugin.
- Para execucao confiavel em producao, documentar uso de cron externo chamando `front/cron.php` como usuario do webserver.

## 15. Acoes massivas

- Para habilitar acoes massivas em itemtypes do plugin, registrar hook `use_massive_action`.
- Para adicionar acoes especificas a itemtypes do core, implementar `plugin_pluginname_MassiveActions($type)`.
- Na classe alvo, implementar `showMassiveActionsSubForm()` e `processMassiveActionsForOneItemtype()`.
- Marcar cada item processado com `ACTION_OK` ou `ACTION_KO` e adicionar mensagens claras em caso de erro.

## 16. Internacionalizacao

- Usar funcoes gettext do GLPI, como `__()`, `_n()` e `_x()`.
- Manter catalogos `.pot`, `.po` e `.mo`.
- O esqueleto `empty` fornece ferramentas para extrair strings e compilar traducoes.
- Mesmo plugin privado deve usar gettext para facilitar manutencao e futura publicacao.

## 17. Testes e qualidade

Testes:

- Criar `tests/bootstrap.php` para carregar GLPI, ativar o plugin e validar prerequisitos.
- Colocar testes em `tests/units`.
- A documentacao de plugin ainda cita Atoum para testes de plugins; o core GLPI atual documenta PHPUnit. Vamos confirmar a escolha ao definir o esqueleto, mas o projeto deve ter testes automatizados desde cedo.

Qualidade:

- GLPI 10+ segue PSR-12.
- Usar `glpi-project/coding-standard` ou o conjunto de ferramentas do esqueleto `empty`.
- Rodar PHPCS, PHPStan, ESLint, Stylelint e TwigCS conforme stack usada.
- Documentar metodos publicos quando o comportamento nao for herdado diretamente.
- Usar aspas simples para chaves de array, constantes e strings de traducao; aspas duplas quando houver interpolacao ou caracteres especiais.

## 18. Publicacao, catalogo e Marketplace

Catalogo GLPI:

- Codigo em repositorio Git publico.
- Licenca open source.
- Arquivo XML publico em URL raw.
- XML deve conter `name`, `key`, `state`, `logo`, descricoes curtas e longas por idioma, homepage, download, issues, readme, autores, versoes, compatibilidades, idiomas, licenca, tags e screenshots.
- Enviar XML pela pagina dedicada do catalogo; Teclib' revisa e ativa apos verificacoes.

Marketplace:

- O plugin precisa estar primeiro publicado no catalogo.
- O arquivo compactado deve conter um diretorio raiz com nome exatamente igual ao nome tecnico.
- `<key>` do XML deve casar exatamente com o diretorio tecnico.
- Cada versao precisa ter `download_url`.
- `compatibility` deve usar constraint compativel com Composer, por exemplo `~10.0.7`.
- URLs de XML e download precisam ser publicas e baixaveis.
- Teclib' revisa aspectos tecnicos, seguranca e relevancia; Cloud Marketplace tem requisitos mais rigorosos.
- O plugin pode ser desativado se causar bug grave, vulnerabilidade critica ou deixar de cumprir requisitos.

## 19. Empacotamento e ambiente

- Pacotes Linux podem separar configuracao, codigo, dados e logs conforme FHS:
  - `/etc/glpi` para configuracao.
  - `/usr/share/glpi` para paginas web read-only.
  - `/var/lib/glpi/files` para dados, cache, documentos, cron e plugins.
  - `/var/log/glpi` para logs.
- Em producao, plugin nao deve depender de permissao de escrita no seu diretorio.
- Distribuicoes podem preferir bibliotecas e fontes do sistema, em vez de vendors empacotados.

## 20. Direcao recomendada para este projeto

Decisao inicial recomendada:

- Usar `pluginsGLPI/empty` como base de esqueleto, ajustando nome tecnico e metadados.
- Comecar com `src/`, `templates/`, `front/`, `tests/`, `composer.json`, `setup.php` e `hook.php`.
- Projetar para GLPI mantido atualmente. Se o usuario confirmar foco em GLPI 11, usar controllers para endpoints novos. Se houver necessidade de GLPI 10, manter telas principais em `front/`.
- Tratar permissao, migracoes, gettext, changelog e testes como requisitos de primeira versao, nao como acabamento final.

## 21. Decisoes do projeto

Definidas em 2026-06-18:

- Nome funcional: `New Workflow`.
- Nome tecnico e diretorio: `neworkflow`.
- Namespace base: `GlpiPlugin\Neworkflow`.
- Versao inicial: `0.1.0`.
- Versao alvo: GLPI `>= 11.0.0`.
- Versao minima do PHP: `8.2`.
- Licenca inicial: MIT.

Ainda pendentes:

- Tipo de distribuicao: privado, catalogo publico, Marketplace on-premise ou Marketplace Cloud.
- URL do repositorio, homepage, suporte e metadados de publicacao.
- Modelo de dados inicial e itemtypes envolvidos.
- Nivel de integracao: menus, abas em objetos core, notificacoes, tarefas automaticas, API ou dashboard.

## 22. Fontes consultadas

- GLPI Developer Documentation - Plugins: https://glpi-developer-documentation.readthedocs.io/en/latest/plugins/index.html
- Guidelines: https://glpi-developer-documentation.readthedocs.io/en/latest/plugins/guidelines.html
- Requirements: https://glpi-developer-documentation.readthedocs.io/en/latest/plugins/requirements.html
- Database: https://glpi-developer-documentation.readthedocs.io/en/latest/plugins/database.html
- Objects: https://glpi-developer-documentation.readthedocs.io/en/latest/plugins/objects.html
- Hooks: https://glpi-developer-documentation.readthedocs.io/en/latest/plugins/hooks.html
- Controllers: https://glpi-developer-documentation.readthedocs.io/en/latest/plugins/controllers.html
- Automatic actions: https://glpi-developer-documentation.readthedocs.io/en/latest/plugins/crontasks.html
- Massive actions: https://glpi-developer-documentation.readthedocs.io/en/latest/plugins/massiveactions.html
- Tips and tricks: https://glpi-developer-documentation.readthedocs.io/en/latest/plugins/tips.html
- Notifications: https://glpi-developer-documentation.readthedocs.io/en/latest/plugins/notifications.html
- Unit testing: https://glpi-developer-documentation.readthedocs.io/en/latest/plugins/test.html
- Plugin tutorial: https://glpi-developer-documentation.readthedocs.io/en/latest/plugins/tutorial.html
- JavaScript: https://glpi-developer-documentation.readthedocs.io/en/latest/plugins/javascript.html
- Coding standards: https://glpi-developer-documentation.readthedocs.io/en/latest/codingstandards.html
- Source code management: https://glpi-developer-documentation.readthedocs.io/en/latest/sourcecode.html
- Developer API: https://glpi-developer-documentation.readthedocs.io/en/latest/devapi/index.html
- Packaging: https://glpi-developer-documentation.readthedocs.io/en/latest/packaging.html
- Empty plugin skeleton: https://github.com/pluginsGLPI/empty
- Empty plugin documentation: https://glpi-plugins.readthedocs.io/en/latest/empty/index.html
