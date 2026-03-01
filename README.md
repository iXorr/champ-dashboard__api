## Полезные заметки

### Краткая инструкция по работе с сервером (REST)

Базовый URL:
```text
http://localhost:8000/api
```

Базовые заголовки для всех запросов:
```text
Accept: application/json
Content-Type: application/json
ClientId: <ваш_логин>
```

После логина добавляй:
```text
Authorization: Bearer <token>
```

### Рабочий порядок

1. Зарегистрировать пользователя:
```http
POST /register
{
  "name": "test",
  "email": "test@mail.com",
  "password": "12345678"
}
```

2. Авторизоваться и сохранить `token`:
```http
POST /login
{
  "email": "test@mail.com",
  "password": "12345678"
}
```

3. Основные защищённые запросы:
- `GET /my-boards` - мои доски;
- `GET /allowed-boards` - доски с доступом;
- `POST /boards` с `{"title":"My board"}` - создать доску;
- `POST /boards/{id}/publish` - сделать доску публичной;
- `POST /boards/{id}/like` - поставить лайк;
- `POST /allow-board` с `{"user_email":"user@mail.com","board_id":1}` - выдать доступ;
- `GET /boards/{id}` - получить одну доску;
- `PUT /boards/{id}` с `{"shapes":[...]}` - сохранить shapes.

4. Публичные доски доступны без токена:
- `GET /boards`.

Частые ошибки:
- `401` - нет или неверный `Authorization`;
- `422` - ошибка валидации (смотри поле `errors` в JSON-ответе).
