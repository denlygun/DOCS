# SYSTEM SPECIFICATION DOCUMENT (SSD)

## 1. Загальна інформація

### Назва системи

**CourseWork — вебсистема управління автомобілями та замовленнями**

### Тип системи

Web-based MVC Application

### Опис системи

Система являє собою вебзастосунок для перегляду каталогу автомобілів, оформлення замовлень, управління новинами та взаємодії користувачів із контентом платформи.

Користувачі можуть:

- переглядати список автомобілів;
- переглядати детальну інформацію про автомобілі;
- створювати замовлення;
- додавати автомобілі в обране;
- читати новини;
- залишати відгуки.

Адміністратор має можливість:

- керувати автомобілями;
- редагувати новини;
- контролювати контент системи.

---

# 2. Архітектура системи
## Діаграма архітектури
```mermaid
flowchart LR
Client[Клієнт: Браузер] --> Router[Маршрутизатор]
Router --> Controller[Контролер]
Controller --> Model[Модель]
Model --> DB[(MySQL)]
DB --> Model
Model --> Controller
Controller --> View[Представлення]
View --> Client
```
## Архітектурний стиль

Система реалізована за шаблоном MVC (Model-View-Controller).

### Backend

- PHP
- MVC Architecture

### Frontend

- HTML5
- CSS3
- JavaScript

### База даних

- MySQL

## Основні компоненти системи

### Controllers

Відповідають за обробку HTTP-запитів.

Основні контролери:

- CarsController
- OrdersController
- UsersController
- NewsController
- FavoritesController
- ReviewsController

### Models

Відповідають за роботу з базою даних.

Основні моделі:

- Cars
- Orders
- Users
- News
- Favorites
- Reviews

### Views

Відповідають за відображення інтерфейсу користувача.

---

# 3. Функціональні вимоги

## FR-1 Реєстрація користувача

Система повинна дозволяти створення нового акаунта користувача.

## FR-2 Авторизація

Система повинна забезпечувати вхід користувача до особистого кабінету.

## FR-3 Перегляд автомобілів

Користувач повинен мати можливість переглядати каталог автомобілів.

## FR-4 Детальна інформація про автомобіль

Система повинна відображати детальну інформацію про вибраний автомобіль.

## FR-5 Створення замовлення

Авторизований користувач повинен мати можливість оформити замовлення.

## FR-6 Додавання в обране

Користувач повинен мати можливість додавати автомобілі до списку обраного.

## FR-7 Перегляд новин

Система повинна надавати можливість перегляду новин.

## FR-8 Адміністративна панель

Адміністратор повинен мати можливість:

- додавати автомобілі;
- редагувати автомобілі;
- видаляти автомобілі;
- керувати новинами.

---

# 4. Нефункціональні вимоги

## Продуктивність

- Час відповіді системи не повинен перевищувати 2 секунд.
- Система повинна підтримувати одночасну роботу кількох користувачів.

## Безпека

- Авторизація користувачів.
- Session-based authentication.
- Захист адміністративних сторінок.
- Валідація вхідних даних.

## Надійність

- Система повинна обробляти помилки без аварійного завершення роботи.
- Дані повинні коректно зберігатися у базі даних.

## Масштабованість

- Можливість додавання нових модулів.
- Можливість розширення функціоналу.

---

# 5. Опис бази даних
## ER-діаграма
```mermaid
erDiagram
    users {
        int id PK
        varchar login
        varchar password
        varchar role
    }
    cars {
        int id PK
        varchar brand
        varchar model
        int year
        decimal price
        varchar color
    }
    orders {
        int id PK
        int user_id FK
        int car_id FK
        varchar status
    }
    news {
        int id PK
        varchar title
        text content
    }
    favorites {
        int id PK
        int user_id FK
        int car_id FK
    }
    reviews {
        int id PK
        int user_id FK
        int car_id FK
        text comment
    }

    users ||--o{ orders : "робить"
    cars ||--o{ orders : "є в"
    users ||--o{ favorites : "додає"
    cars ||--o{ favorites : "в обране"
    users ||--o{ reviews : "пише"
    cars ||--o{ reviews : "про"
```
## Таблиця `users`

| Поле | Тип | Опис |
|------|------|------|
| id | INT | Ідентифікатор |
| login | VARCHAR | Логін |
| password | VARCHAR | Пароль |
| role | VARCHAR | Роль користувача |

## Таблиця `cars`

| Поле | Тип | Опис |
|------|------|------|
| id | INT | Ідентифікатор |
| brand | VARCHAR | Бренд |
| model | VARCHAR | Модель |
| year | INT | Рік випуску |
| price | DECIMAL | Ціна |
| color | VARCHAR | Колір |

## Таблиця `orders`

| Поле | Тип | Опис |
|------|------|------|
| id | INT | Ідентифікатор |
| user_id | INT | ID користувача |
| car_id | INT | ID автомобіля |
| status | VARCHAR | Статус замовлення |

## Таблиця `news`

| Поле | Тип | Опис |
|------|------|------|
| id | INT | Ідентифікатор |
| title | VARCHAR | Заголовок |
| content | TEXT | Вміст новини |

---

# 6. API Specification

## Формат даних

JSON

## Авторизація

Session Authentication

## Основні endpoints

### GET /cars

Отримання списку автомобілів.

### POST /orders/create

Створення нового замовлення.

---

# 7. Deployment

## Середовище розгортання

- Apache / Nginx
- PHP 8+
- MySQL

## Запуск проєкту

```bash
git clone repository
```
```bash
Import database into MySQL
```
```bash
Configure database connection
```
# 8. Use Case
## Use Case діаграма
```mermaid
flowchart TD
    User[Користувач]
    Admin[Адміністратор]
    
    subgraph UseCases
        Register[Реєстрація]
        Login[Вхід]
        ViewCars[Перегляд авто]
        ViewDetails[Деталі авто]
        CreateOrder[Створення замовлення]
        AddToFav[Додати в обране]
        ReadNews[Читати новини]
        LeaveReview[Залишити відгук]
        ManageCars[Управління авто]
        ManageNews[Управління новинами]
    end
    
    User --> Register
    User --> Login
    User --> ViewCars
    User --> ViewDetails
    User --> CreateOrder
    User --> AddToFav
    User --> ReadNews
    User --> LeaveReview
    
    Admin --> ManageCars
    Admin --> ManageNews
```
## Користувач може:
- зареєструватися;
- увійти в систему;
- переглядати автомобілі;
- створювати замовлення;
- додавати автомобілі в обране.
## Адміністратор може:
- керувати автомобілями;
- керувати новинами;
- модерувати контент
# 9. Висновок
Розроблена система забезпечує ефективне управління каталогом автомобілів, замовленнями та користувацьким контентом. MVC-архітектура дозволяє легко масштабувати та підтримувати проєкт.