# 🎞️ MyMovieCollection

Criado e desenvolvido para a UFCD 5425 - Projeto de tecnologias e programação de sistemas de informação, realizada no âmbito do curso Programação WEB (D053 2026) do Centro de Emprego e Formação Profissional de Aveiro, este website, criado com recurso às tecnologias e linguagens de programação aprendidas ao longo do curso como HTML, CSS, Bootstrap, JavaScript, PHP e SQL, permite aos utilizadores criarem uma conta e criarem a sua lista de filmes pessoal. Os administradores têm uma página que funciona como back-office com várias opções para gerir a base de dados e o sistema.

---

## ▶️ Como Usar Localmente

1. Instalar a applicação XAMPP e os módulos Apache e MySQL => https://www.apachefriends.org/download.html
2. Clonar o repositório para a pasta `htdocs` da instalação do XAMPP (por defeito está em C:/xampp/)
3. Abrir o XAMPP e iniciar os serviços do Apache e MySQL clicando nos botões `Start` na secção `Actions`
4. Ainda no XAMPP, clicar em `Admin` do serviço MySQL na secção `Actions` para abrir o PHPMyAdmin
5. No PHPMyAdmin, clicar em `Import` e na secção `File to import:` clicar em `Browse`
6. Ir à pasta `db` do projeto e escolher o script SQL com o nome `database_initializer.sql`
7. No fim da página clicar em `Import` e verificar que o código SQL foi todo executado correctamente
8. Na janela lateral à esquerda (ou clicando em `Databases` no menu no topo), verificar que a base de dados `mymoviecollection` existe e clicando nela que tem as tabelas `movies`, `users` e `users_movies`
9. De novo no XAMPP, clicar em `Admin` do serviço Apache na secção `Actions` para abrir no browser (em alternativa, aceder directamente a http://localhost/ no browser)
    <br>9.1. [OPCIONAL]: se houverem vários projetos/pastas na pasta `htdocs` do XAMPP, clicar na pasta MyMovieCollection para abrir este projeto
10. Navegar pelo website!

Nota: Administrador pré-definido: `username: admin | password: admin`

---

## 🗄️ Database Schema

```mermaid
erDiagram

    USERS {
        INT id_user PK
        VARCHAR username
        VARCHAR password_hash
        ENUM role
        TIMESTAMP created_at
    }

    MOVIES {
        INT id_movie PK
        VARCHAR title
        VARCHAR original_title
        TINYTEXT lang
        TEXT overview
        DATE release_date
        VARCHAR image_url
        TIMESTAMP created_at
    }

    USERS_MOVIES {
        INT id_users_movies PK
        INT id_user FK
        INT id_movie FK
    }

    USERS ||--o{ USERS_MOVIES : owns
    MOVIES ||--o{ USERS_MOVIES : contains
```

---

## ✨ Funcionalidades

### Autenticação de Utilizadores
- Registo de utilizadores com armazenamento seguro das palavras-passe através de hash.
- Início de sessão e gestão de sessões.
- Controlo de acesso baseado em perfis (`user` e `admin`).

### Filmes
- Consulta do catálogo de filmes armazenado na base de dados.
- Visualização de informação sobre cada filme, incluindo título, descrição, data de lançamento, etc.
- Adição de filmes à coleção pessoal do utilizador.

### Minha Coleção
- Visualização da coleção de filmes do utilizador.
- Remoção individual de filmes da coleção.

### Painel de Administração
Os utilizadores com perfil de Administrador têm acesso a uma página de gestão da base de dados (Gerir DB), onde podem administrar as tabelas da aplicação.

### Tabela `movies`
- Criar a tabela.
- Inserir os dados dos filmes na tabela.
- Eliminar todos os registos da tabela.
- Eliminar a tabela.

### Tabela `users`
- Listar todos os utilizadores.
- Listar todos os administradores.
- Criar novas contas de utilizador.
- Editar o nome de utilizador.
- Promover utilizadores a administradores.
- Despromover administradores para utilizadores.
- Eliminar contas de utilizador.

### Tabela `users_movies`
- Criar a tabela.
- Eliminar todos os registos da tabela.
- Eliminar a tabela.

---

## 👤 Author

Built by **Hugo Capela**

- GitHub: [@HugoCapela](https://github.com/HugoCapela)
- LinkedIn: [hugocapela](https://www.linkedin.com/in/hugocapela/)
