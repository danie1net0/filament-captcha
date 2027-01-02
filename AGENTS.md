# Regras do projeto

Pacote Laravel público com captcha para formulários do Filament, compatível com as versões do PHP, do Laravel e do
Filament declaradas no `composer.json`.

## Checagem

- `composer check` precisa passar antes de todo push. Ele roda o lint, a análise estática, o Rector, a cobertura e a
  mutação. O Sonda exige PHP 8.4, embora o pacote aceite o 8.3.
- Cobertura de linhas e branches em 100%, medida com o Sonda (`composer test:coverage`).
- Nenhum mutante sobrevivente (`composer test:mutation`, que exige PCOV ou Xdebug).

## Código

- O código precisa funcionar na menor versão do Laravel e do Filament suportada. Atributos que só existem no Laravel 13
  ficam de fora enquanto o pacote aceitar versões anteriores.
- Toda classe tem teste próprio, em `tests/`, no mesmo caminho que ela tem em `src/`.
- Sem `else`, sem `if` aninhado e sem nome abreviado, inclusive no JavaScript das views.

## Idioma

- Código, comentários e descrições de teste em inglês.
- `README.md` em inglês e `README.pt-BR.md` em português, atualizados na mesma mudança.
- O site (`website/`, em Docusaurus) tem inglês em `docs/`, português em `i18n/pt-BR/` e espanhol em `i18n/es/`, os três
  atualizados na mesma mudança. Título traduzido que recebe link de outra página leva a âncora em inglês
  (`{/* #test-keys */}`).

## Git

- Branch principal: `master`.
- Commits em inglês, em Conventional Commits: o semantic-release calcula a versão e escreve o `CHANGELOG.md` a partir
  deles.
