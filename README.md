# Официальный набор компонентов

Репозиторий компонентов для **Магазина компонентов EVA CMS** (`vendor: evacms`).

## Компоненты
- `evacms-gridgallery` — Gridgallery

## Проверка и публикация
```bash
php eva2/cli.php store check .
git init && git add . && git commit -m "Initial release"
git tag v1.0.0 && git push -u origin main --tags
```
