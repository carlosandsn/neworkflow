# New Workflow

Plugin de gerenciamento de fluxos de trabalho para GLPI.

## Estado

O projeto esta em desenvolvimento inicial. A primeira versao do dominio e das
funcionalidades sera definida antes da criacao das tabelas e das telas.

## Requisitos

- GLPI 11.0.0 ou superior.
- PHP 8.2 ou superior.
- Composer para instalar e executar as ferramentas de desenvolvimento.

## Instalacao para desenvolvimento

1. Disponibilize este repositorio em `plugins/neworkflow` dentro de uma
   instalacao do GLPI.
2. Execute `composer install` no diretorio do plugin.
3. Acesse `Configuracao > Plugins` no GLPI.
4. Instale e ative o plugin `New Workflow`.

O nome do diretorio deve permanecer exatamente `neworkflow`.

## Estrutura

- `setup.php`: inicializacao e metadados reconhecidos pelo GLPI.
- `hook.php`: instalacao, atualizacao e desinstalacao.
- `src/`: classes PHP carregadas pela convencao PSR-4 do GLPI.
- `src/Controller/`: controllers e rotas do GLPI 11.
- `templates/`: templates Twig.
- `tests/`: testes automatizados.
- `docs/`: decisoes e diretrizes do projeto.

## Desenvolvimento

```shell
composer validate --strict
composer lint
```

Consulte `docs/glpi-plugin-diretrizes.md` antes de introduzir novas
integracoes com o GLPI.

## Licenca

MIT. Consulte `LICENSE`.
