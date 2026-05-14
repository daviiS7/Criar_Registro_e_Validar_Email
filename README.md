# 🔐 Sistema de Registro de Conta com Verificação de E-mail

Este é um sistema simples de cadastro de usuários com validação de e-mail utilizando PHP, MySQL e envio de código de verificação. O projeto foi desenvolvido para fins de estudo e testes em ambiente local com XAMPP.

---

## 🚀 Tecnologias utilizadas

- PHP (Backend)
- MySQL (Banco de dados)
- XAMPP (Servidor local Apache + MySQL)
- Composer (Gerenciamento de dependências)
- HTML5 / CSS3 (Frontend básico)

---

## 📌 Funcionalidades

- Cadastro de usuários
- Envio de código de verificação por e-mail
- Validação de conta após código correto
- Login após confirmação do e-mail
- Sistema simples e funcional para testes locais

---

## 🧪 Como rodar o projeto

1. Instale o XAMPP
2. Coloque o projeto na pasta: htdocs/
3. Inicie o Apache e MySQL no XAMPP
4. Crie o banco de dados no phpMyAdmin
5. Instale e Execute a composer(caso necessário):
6. Acesse no navegador: http://localhost/nome-do-projeto

---

#Sql do projeto
```sql
CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100),
 email VARCHAR(150) UNIQUE,
 password VARCHAR(255),
 verification_code VARCHAR(10),
 is_verified TINYINT DEFAULT 0,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```
#IMAGEM 1:
![Tela de cadastro](img_project/imagem1.png)

#IMAGEM 2:
![Tela de validção através de um código enviado para o email cadastrado](img_project/imagem2.png)

#IMAGEM 3:
![Tela do Código no Email](img_project/imagem3.png)

#IMAGEM 4:
![Tela de Email confirmado como válido](img_project/iamgem4.png)


