# VG Du Corte - Barbearia Premium

Página oficial da barbearia **VG Du Corte** localizada em Barreto Viana 100, Viamão/RS. Sistema completo de agendamento online com integração WhatsApp automática.

## 🎯 Features

- ✂️ **Catálogo de Cortes** - Exibição de serviços com preços
- 👥 **Perfil dos Barbeiros** - Informações e avaliações dos profissionais
- 📅 **Sistema de Agendamento** - Formulário responsivo com validações
- 💬 **Integração WhatsApp** - Confirmação automática via WhatsApp
- 🎨 **Design Premium** - Interface moderna com paleta de cores elegante
- 📱 **Responsivo** - Otimizado para desktop, tablet e mobile
- 🔗 **Botão WhatsApp Flutuante** - Acesso rápido ao contato

## 📂 Estrutura do Projeto

```
barbearia/
├── index.php              # (alias para inicio.php)
├── inicio.php             # Página inicial com hero, cortes e barbeiros
├── agendamento.php        # Sistema de agendamento completo
├── config.php             # Configuração do banco de dados
├── database.sql           # Schema do banco de dados
├── script.js              # JavaScript principal (menu mobile, validações)
├── style.css              # Estilos CSS globais
├── action/
│   └── (scripts PHP para processamento)
├── assets/
│   ├── script.js          # Scripts adicionais
│   └── style.css          # Estilos adicionais
├── img/
│   ├── LOGO.jpg           # Logo da barbearia
│   ├── BRAYAN.jpeg        # Foto do barbeiro Brayan
│   ├── vg.jpg             # Foto do barbeiro Vitor
│   ├── natural.jpeg       # Imagem Corte Natural
│   ├── pigmentado.jpeg    # Imagem Corte + Pigmentação
│   ├── luzes.jpeg         # Imagem Corte + Luzes
│   └── platinado.jpeg     # Imagem Corte + Platinado
└── README.md              # Este arquivo
```

## 🚀 Como Usar

### Requisitos
- PHP 7.4+
- MySQL/MariaDB
- XAMPP ou servidor Apache local

### Instalação

1. **Clonar/Copiar projeto**
   ```bash
   cp -r barbearia c:\xampp\htdocs\portfolio\barbearia
   ```

2. **Criar banco de dados**
   - Abra phpMyAdmin em `http://localhost/phpmyadmin`
   - Crie um banco `barbearia`
   - Importe `database.sql`:
     ```sql
     CREATE DATABASE barbearia CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
     USE barbearia;
     SOURCE database.sql;
     ```

3. **Configurar banco de dados**
   - Abra `config.php`
   - Ajuste credenciais (host, user, password, dbname)

4. **Acessar**
   - Página inicial: `http://localhost/portfolio/barbearia/inicio.php`
   - Agendamento: `http://localhost/portfolio/barbearia/agendamento.php`

## 🎨 Paleta de Cores

| Cor | Valor | Uso |
|-----|-------|-----|
| Preto | `#1a1a1a` | Background principal |
| Cinza Escuro | `#2d2d2d` | Background secundário |
| Cinza Claro | `#e0e0e0` | Texto secundário |
| Branco | `#ffffff` | Texto principal |
| Vermelho Barbearia | `#dc143c` | Acentos/Botões |

## 📋 Páginas Principais

### `inicio.php`
- Hero section com logo lateral
- Grid de 4 cortes disponíveis
- Cards interativos com hover effect
- Seção de barbeiros com avaliações
- Footer com informações de contato

### `agendamento.php`
- Formulário completo com validações
- Seleção de serviço, barbeiro, data e horário
- Validação de domingo (fechado)
- Máscara de telefone automática
- Integração WhatsApp com mensagem pré-formatada
- Feedback visual com mensagens de sucesso/erro

## ⚙️ Funcionalidades JavaScript

### Menu Mobile
- Hamburger menu responsivo
- Toggle automático ao clicar em links

### Validações
- Data não pode ser no passado
- Domingo: fechado (validação automática)
- Horário: 08:00 às 22:00
- Telefone: máscara automática

### Scroll Effects
- Header muda de estilo ao rolar (classe `scrolled`)
- Smooth scroll em âncoras internas

### WhatsApp
- Botão flutuante fixo (canto inferior direito)
- Integração automática ao confirmar agendamento
- Mensagem pré-formatada com dados do cliente

## 🔧 Customização

### Alterar Horários
Edite em `agendamento.php`:
```php
horarioInput.min = '08:00';
horarioInput.max = '22:00';
```

### Alterar Preços/Serviços
No banco de dados, tabela `servicos`:
```sql
INSERT INTO servicos (nome, preco) VALUES ('Seu Corte', 50);
```

### Alterar Cores
Em `style.css`, variáveis CSS:
```css
:root {
    --accent-gold: #dc143c; /* Mude para sua cor */
}
```

## 📱 Responsividade

- **Desktop** (1200px+): Layout completo
- **Tablet** (768px - 1199px): Grid reduzido, menu adequado
- **Mobile** (até 767px): Menu hamburger, formulário single-column

## 🔐 Segurança

- Validação de entrada em formulários (HTML5)
- Escape de HTML com `htmlspecialchars()`
- Prepared statements (recomendado em `config.php`)
- CSRF protection (implementar se necessário)

## 📞 Contato

- **WhatsApp Brayan**: (55) 51 99015-4158
- **WhatsApp Vitor**: (55) 51 99482-6782
- **Endereço**: Barreto Viana 100, Viamão/RS
- **Horários**: Seg-Sáb 08:00-22:00 | Domingo: Fechado

## 👨‍💻 Desenvolvido por

**Cassi Branch**

---

**Última atualização**: Fevereiro 2026
