# Diário de Dores - comitê de arquitetura

### 1. Implementação do ambiente de desenvolvimento
- **O que incomodou:** Bom, basicamente de início o que me incomodou foi pesquisar quais eram as bibliotecas específicas do meu container PHP e a sintaxe tanto do docker-compose quanto do Dockerfile.
- **Frequência:** Em todos os momentos em que era inserida uma nova lib ou uma nova ferramenta.
- **Solução:** Depois de muita pesquisa achei um repositório e uma discussão no Stack Overflow sobre a mudança do nome das dependências; daí com calma analisei o que eu tinha e busquei no repositório as diferenças para consertar o meu erro.

### 2. Implementando Roteamento 

**oque me incomodou:** O dispech, eu utilizava muito variaveis globais como $_get e $_post e nas novas versões a forma como se comportam mudou me fazendo entender e utilizar o $_server['method_uri']



