# Moodle PlayerHUD Availability Restriction

![Moodle](https://img.shields.io/badge/Moodle-4.5%2B-orange?style=flat&logo=moodle&logoColor=white)
![License](https://img.shields.io/badge/License-GPLv3-blue?style=flat)
![Status](https://img.shields.io/badge/Status-Stable-green?style=flat)
[![Latest Release](https://img.shields.io/github/v/release/jeanlucio/moodle-availability_playerhud?style=flat)](https://github.com/jeanlucio/moodle-availability_playerhud/releases)
[![PlayerGames Ecosystem](https://img.shields.io/badge/PlayerGames-Ecosystem-6f42c1?style=flat&logo=gamepad&logoColor=white)](https://jeanlucio.github.io/playergames/)
![Role](https://img.shields.io/badge/Role-Access_Control-d63384?style=flat)
[![Author](https://img.shields.io/badge/by-Jean_Lucio-6f42c1?style=flat)](https://marketplace.moodle.com/user/984)

[![Moodle Plugin CI](https://github.com/jeanlucio/moodle-availability_playerhud/actions/workflows/ci.yml/badge.svg)](https://github.com/jeanlucio/moodle-availability_playerhud/actions/workflows/ci.yml)
[![MDL Shield](https://img.shields.io/endpoint?url=https%3A%2F%2Fmdlshield.com%2Fapi%2Fbadge%2Favailability_playerhud)](https://mdlshield.com/plugins/availability_playerhud)
[![Last Commit](https://img.shields.io/github/last-commit/jeanlucio/moodle-availability_playerhud?style=flat)](https://github.com/jeanlucio/moodle-availability_playerhud/commits)
[![Open Issues](https://img.shields.io/github/issues/jeanlucio/moodle-availability_playerhud?style=flat)](https://github.com/jeanlucio/moodle-availability_playerhud/issues)

[English](#english) | [Português](#português)

---

## English

The **PlayerHUD Availability Condition** is a required-companion extension for the
[PlayerHUD Block](https://github.com/jeanlucio/moodle-block_playerhud). It lets teachers restrict
access to activities, resources, or course sections based on a student's progress in PlayerHUD —
Level, owned Items, Character class, or gamification status.

📚 **[Full documentation](https://jeanlucio.github.io/moodle-availability_playerhud/)** — features,
restriction type reference, the PlayerGames ecosystem, security details, and the full test suite
breakdown.

🎬 **[Video walkthrough (YouTube)](https://youtu.be/GQzy9Ewi-mM?t=146)** — PlayerHUD suite overview starting at the Access Restriction chapter ([also in Portuguese](https://youtu.be/QDVmGMYfBH0?t=161)).

### 📦 Requirements

| Component | Version |
|-----------|---------|
| Moodle    | 4.5+    |
| PHP       | 8.1+    |
| Required dependency | [PlayerHUD Block](https://github.com/jeanlucio/moodle-block_playerhud) |

### 🛠️ Installation & Configuration

1. Install the **PlayerHUD Block** first — this condition depends on it and will not function
   without it.
2. Download the `.zip` file or clone this repository.
3. Extract the folder into your Moodle `availability/condition/` directory.
4. Rename the folder to `playerhud` (if necessary).
   Final path:
   `your-moodle/availability/condition/playerhud/`
5. Visit **Site administration > Notifications** to complete installation.

See the [Usage](https://jeanlucio.github.io/moodle-availability_playerhud/#usage) section of the
full documentation for the restriction type reference.

### 🆘 Support

Found a bug or have a question? Open an issue on the
[issue tracker](https://github.com/jeanlucio/moodle-availability_playerhud/issues).
For general questions or ideas, use [GitHub Discussions](https://github.com/jeanlucio/moodle-availability_playerhud/discussions).

### 📄 License

This project is licensed under the **GNU General Public License v3 (GPLv3)**.

**Copyright:** 2026 Jean Lúcio

### 👤 Maintainer

Maintained by [Jean Lúcio](https://github.com/jeanlucio).

[⬆️ Back to top](#english)

---

## Português

A **Restrição de Acesso do PlayerHUD** é uma extensão complementar obrigatória do
[Bloco PlayerHUD](https://github.com/jeanlucio/moodle-block_playerhud). Ela permite ao professor
restringir o acesso a atividades, recursos ou seções do curso com base no progresso do estudante
no PlayerHUD — Nível, Itens possuídos, Classe de personagem ou status de gamificação.

📚 **[Documentação completa](https://jeanlucio.github.io/moodle-availability_playerhud/pt.html)** —
funcionalidades, referência dos tipos de restrição, o ecossistema PlayerGames, detalhes de
segurança, e o detalhamento completo da suíte de testes.

🎬 **[Vídeo demonstrativo (YouTube)](https://youtu.be/QDVmGMYfBH0?t=161)** — visão geral da suíte PlayerHUD a partir do capítulo de Restrição de Acesso ([também em inglês](https://youtu.be/GQzy9Ewi-mM?t=146)).

### 📦 Requisitos

| Componente | Versão |
|------------|--------|
| Moodle     | 4.5+   |
| PHP        | 8.1+   |
| Dependência obrigatória | [Bloco PlayerHUD](https://github.com/jeanlucio/moodle-block_playerhud) |

### 🛠️ Instalação e Configuração

1. Instale o **Bloco PlayerHUD** primeiro — esta condição depende dele e não funcionará sem ele.
2. Baixe o arquivo `.zip` ou clone este repositório.
3. Extraia a pasta para o diretório `availability/condition/` do seu Moodle.
4. Renomeie para `playerhud` (se necessário).
   Caminho final:
   `seu-moodle/availability/condition/playerhud/`
5. Acesse **Administração do site > Notificações** para concluir a instalação.

Veja a seção [Como Usar](https://jeanlucio.github.io/moodle-availability_playerhud/pt.html#usage)
da documentação completa para a referência dos tipos de restrição.

### 🆘 Suporte

Encontrou um bug ou tem alguma dúvida? Abra uma issue no
[rastreador de issues](https://github.com/jeanlucio/moodle-availability_playerhud/issues).
Para perguntas gerais ou ideias, use as [Discussions do GitHub](https://github.com/jeanlucio/moodle-availability_playerhud/discussions).

### 📄 Licença

Este projeto é licenciado sob a **GNU General Public License v3 (GPLv3)**.

**Copyright:** 2026 Jean Lúcio

### 👤 Mantenedor

Mantido por [Jean Lúcio](https://github.com/jeanlucio).

[⬆️ Voltar ao topo](#português)
