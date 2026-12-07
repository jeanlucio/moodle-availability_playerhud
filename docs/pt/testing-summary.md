# 🧪 Testes Automatizados

O plugin inclui testes unitários/integração (PHPUnit) e de aceitação em navegador (Behat),
executados a cada push de CI contra a matriz completa (Moodle 4.5 → 5.2, PostgreSQL & MariaDB).

### PHPUnit — Testes Unitários e de Integração

| Arquivo de teste | Casos |
|-------------------|------:|
| `availability_reads_test.php` | 4 |
| `backup/restore_test.php` | 4 |
| `condition_test.php` | 24 |
| `frontend_test.php` | 8 |
| `local/availability_repair_test.php` | 3 |
| `privacy/provider_test.php` | 1 |
| **Total** | **44** |

```bash
vendor/bin/phpunit --testsuite availability_playerhud
```

**Cobertura de linhas total** (PHPUnit + Xdebug): **94%**.

### Behat — Testes de Aceitação

| Arquivo de feature | Cenários |
|--------------------|--------:|
| `allow_add.feature` | 3 |
| `restriction_level.feature` | 2 |
| `restriction_gamification.feature` | 2 |
| `restriction_hidden.feature` | 1 |
| **Total** | **8** |

```bash
php admin/tool/behat/cli/init.php
vendor/bin/behat --tags=@availability_playerhud --profile=chrome
```

[Detalhamento completo dos testes e tabela de cobertura →]({{ '/testing-pt.html' | relative_url }})
