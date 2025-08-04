## Описание
Проект реализован с использованием Docker и Laravel. Для запуска используется Docker Compose.

## Запуск проекта
```bash
git clone https://github.com/C0rTeZ13/SVKTestTask.git
cd SVKTestTask
```
Команда для сборки и запуска проекта:
```bash
docker compose up -d --build
```

В результате будет поднято два контейнера:
- **svk-app-1**,
- **svk-webserver-1**

## Настройка окружения
Создайте файлы `.env` и `.env.testing` на основе `.env.example` и при необходимости настройте параметры окружения.
В частности заполните `TEST_TASK_API_URL` и `TEST_TASK_API_TOKEN` в `.env`.

## Интерактивная документация Swagger
Доступна по адресу:
```bash
http://localhost:8000/api-docs
```

## Тесты
Для запуска:
```bash
docker exec svk-app-1 composer test
```
Также тесты запускаются pre-push хуком.
