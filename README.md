# food-service-simulation
モダンPHPの練習の為に取り組んだ簡易的なレストラン注文システムです。

## UML図
```mermaid
classDiagram
    direction TB

    class Person {
        <<abstract>>
        -string name
        -int age
        -string address
        +getName() string
    }

    class Employee {
        -int employeeId
        -float salary
    }

    class Customer {
        +interestedCategories(Restaurant restaurant) string[]
        +order(Restaurant restaurant, string[] categories) Invoice
    }

    class Chef {
        +prepareFood(FoodOrder order) string
    }

    class Cashier {
        +generateOrder(string[] categories, Restaurant restaurant) FoodOrder
        +generateInvoice(FoodOrder order) Invoice
    }

    class Restaurant {
        -FoodItem[] menu
        -Employee[] employees
        +order(string[] categories) Invoice
        +getMenu() FoodItem[]
    }

    class FoodItem {
        <<abstract>>
        -string name
        -string description
        -float price
        +getName() string
        +getPrice() float
        +getCategory() string$
    }

    class HawaiianPizza
    class Spaghetti
    class Fettuccine
    class CheeseBurger

    class FoodOrder {
        -FoodItem[] items
        -DateTimeImmutable orderTime
        +getItems() FoodItem[]
        +getOrderTime() DateTimeImmutable
    }

    class Invoice {
        -float finalPrice
        -DateTimeImmutable orderTime
        -int estimatedTimeInMinutes
        +__toString() string
    }

    Person <|-- Employee
    Person <|-- Customer

    Employee <|-- Chef
    Employee <|-- Cashier

    FoodItem <|-- HawaiianPizza
    FoodItem <|-- Spaghetti
    FoodItem <|-- Fettuccine
    FoodItem <|-- CheeseBurger

    Restaurant "1" o-- "0..*" FoodItem : menu
    Restaurant "1" o-- "0..*" Employee : employees
    FoodOrder "1" o-- "0..*" FoodItem : items

    Customer ..> Restaurant : orders
    Restaurant ..> Cashier : delegates
    Restaurant ..> Chef : delegates
    Restaurant ..> Invoice : returns

    Cashier ..> Restaurant : reads menu
    Cashier ..> FoodOrder : creates
    Cashier ..> Invoice : creates

    Chef ..> FoodOrder : prepares
```

## シーケンス図
```mermaid
sequenceDiagram
    participant Main as main.php
    participant Customer
    participant Restaurant
    participant Cashier
    participant Chef

    Note over Main,Chef: Initialize objects and restaurant

    Main->>Customer: interestedCategories(restaurant)
    activate Customer

    Customer->>Restaurant: getMenu()
    Restaurant-->>Customer: FoodItem[]

    Note right of Customer: Extract categories<br/>Remove duplicates<br/>Randomly select categories

    Customer-->>Main: string[] categories
    deactivate Customer

    Main->>Customer: order(restaurant, categories)
    activate Customer

    Customer->>Restaurant: order(categories)
    activate Restaurant

    Note right of Restaurant: Find Cashier and Chef

    Restaurant->>Cashier: generateOrder(categories, restaurant)
    activate Cashier

    Cashier->>Restaurant: getMenu()
    Restaurant-->>Cashier: FoodItem[]

    Note right of Cashier: Match food items<br/>Create FoodOrder

    Cashier-->>Restaurant: FoodOrder
    deactivate Cashier

    Restaurant->>Chef: prepareFood(foodOrder)
    activate Chef

    Note right of Chef: Extract food names<br/>Prepare cooking message

    Chef-->>Restaurant: Cooking message
    deactivate Chef

    Note right of Restaurant: Print cooking message

    Restaurant->>Cashier: generateInvoice(foodOrder)
    activate Cashier

    Note right of Cashier: Calculate total price<br/>Calculate estimated time<br/>Create Invoice

    Cashier-->>Restaurant: Invoice
    deactivate Cashier

    Restaurant-->>Customer: Invoice
    deactivate Restaurant

    Customer-->>Main: Invoice
    deactivate Customer

    Note over Main: Print invoice
```
