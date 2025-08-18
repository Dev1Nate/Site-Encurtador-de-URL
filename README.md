# 🌐 Site Encurtador de URL

![HTML](https://img.shields.io/badge/HTML-5-orange?logo=html5)
![CSS](https://img.shields.io/badge/CSS-3-blue?logo=css3)
![PHP](https://img.shields.io/badge/PHP-8-purple?logo=php)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-blueviolet?logo=bootstrap)
![License](https://img.shields.io/github/license/Dev1Nate/Site-Encurtador-de-URL)

Interface web simples para encurtar URLs, desenvolvida em **HTML, CSS, PHP e Bootstrap**.  
O projeto faz integração com um executável/script (`shortener.exe`) que processa a URL e retorna a versão encurtada.

---

## ⚙️ Tecnologias Utilizadas
- **HTML5** e **CSS3**
- **Bootstrap 5.3** (CDN)
- **PHP 8.x**
- **Executável/script externo (`shortener.exe`)** responsável por encurtar as URLs

---

## 🚀 Funcionalidades
- Interface amigável para encurtar URLs
- Exibição do resultado com link clicável
- Tratamento de erros (ex.: falha na conversão da URL)
- Responsivo com **Bootstrap**

---

## 📌 Estrutura do Projeto
```
.
├── index.php        → Página principal com formulário
├── style.css        → Estilos customizados
├── pngegg.png       → Logo exibida no header
└── scripts/
    └── shortener.exe → Script/execução do encurtador
```

---

## 🔑 Fluxo de Uso
1. O usuário insere a URL no campo de texto
2. O PHP chama o script `shortener.exe` via `shell_exec`
3. O resultado é exibido na tela:
   - **Sucesso:** link encurtado e clicável
   - **Erro:** mensagem *"ERRO AO CONVERTER A URL"*

---

## 🖼️ Captura de Tela
*(adicione aqui uma imagem da página rodando — `printscreen` do navegador com o site)*

---

## 🛠️ Como Executar Localmente

### Pré-requisitos
- Servidor PHP local (ex.: [XAMPP](https://www.apachefriends.org/pt_br/index.html), [Laragon](https://laragon.org/), [WAMP](https://www.wampserver.com/))
- `shortener.exe` presente na pasta `/scripts`

### Passos
1. Clonar o repositório:
   ```bash
   git clone https://github.com/Dev1Nate/Site-Encurtador-de-URL.git
   ```
2. Colocar a pasta no diretório do servidor PHP (ex.: `htdocs/` no XAMPP)
3. Iniciar o servidor e acessar em:
   ```
   http://localhost/Site-Encurtador-de-URL/
   ```
4. Inserir uma URL e encurtar 🚀

---

## 📜 Licença
Distribuído sob a licença **GPL-3.0**. Veja o arquivo [LICENSE](LICENSE) para mais detalhes.

---

## ✨ Melhorias Futuras
- [ ] Criar integração direta com a **API Encurtador de URL** em Java  
- [ ] Adicionar histórico de links encurtados  
- [ ] Melhorar o design com feedback visual ao usuário  
- [ ] Suporte a múltiplos scripts (Python, exe, etc.)

---

## 👨‍💻 Autor
Desenvolvido por **[Dev1Nate](https://github.com/Dev1Nate)** 🚀
