# ERD - Webbanhang

```mermaid
erDiagram
    categories ||--o{ products : "co nhieu"
    users ||--o{ cart_items : "co nhieu"
    products ||--o{ cart_items : "duoc them vao"
    users ||--o{ orders : "dat"
    orders ||--o{ order_items : "gom"
    products ||--o{ order_items : "duoc mua"

    categories {
        INT id PK
        VARCHAR name
        TEXT description
    }

    products {
        INT id PK
        INT category_id FK
        VARCHAR name
        INT price
        INT old_price
        INT stock
        VARCHAR image
        TEXT description
        TINYINT featured
    }

    users {
        INT id PK
        VARCHAR name
        VARCHAR email UK
        VARCHAR password
        VARCHAR phone
        VARCHAR address
        VARCHAR identity_number
        VARCHAR gender
        TIMESTAMP created_at
    }

    cart_items {
        INT id PK
        INT user_id FK
        INT product_id FK
        INT quantity
        TIMESTAMP created_at
        TIMESTAMP updated_at
    }

    orders {
        INT id PK
        INT user_id FK
        VARCHAR receiver_name
        VARCHAR address
        VARCHAR phone
        INT total
        TIMESTAMP created_at
    }

    order_items {
        INT id PK
        INT order_id FK
        INT product_id FK
        VARCHAR product_name
        INT price
        INT quantity
    }
```

## Quan he

- `categories` 1 - N `products`: một danh mục có nhiều sản phẩm.
- `users` 1 - N `cart_items`: một người dùng có nhiều dòng trong giỏ hàng.
- `products` 1 - N `cart_items`: một sản phẩm có thể nằm trong nhiều giỏ hàng.
- `users` 1 - N `orders`: một người dùng có thể đặt nhiều đơn hàng.
- `orders` 1 - N `order_items`: một đơn hàng gồm nhiều sản phẩm.
- `products` 1 - N `order_items`: một sản phẩm có thể xuất hiện trong nhiều chi tiết đơn hàng.

## Ghi chu

- `cart_items` có khóa unique `unique_user_product (user_id, product_id)`, nên mỗi user chỉ có một dòng giỏ hàng cho cùng một sản phẩm.
- `order_items.product_id` cho phép `NULL`, vì khi sản phẩm bị xóa thì chi tiết đơn hàng vẫn giữ lại `product_name`, `price`, `quantity`.
