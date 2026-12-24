# ER-диаграмма InteriorHub

Схема базы данных по разделу 9 [docs/TZ.md](TZ.md).

```mermaid
erDiagram
    cities ||--o{ users : "city_id"
    users ||--o| designer_profiles : "user_id"
    users ||--o{ users : "referred_by"
    users ||--o{ projects : "designer_id"
    cities ||--o{ projects : "city_id"
    styles ||--o{ projects : "style_id"
    room_types ||--o{ projects : "room_type_id"
    projects ||--o{ project_images : "project_id"
    projects ||--o{ project_tag : "project_id"
    tags ||--o{ project_tag : "tag_id"
    projects ||--o{ project_views : "project_id"
    users ||--o{ project_views : "user_id"
    projects ||--o{ likes : "project_id"
    users ||--o{ likes : "user_id"
    projects ||--o{ favorites : "project_id"
    users ||--o{ favorites : "user_id"
    users ||--o{ collections : "user_id"
    collections ||--o{ collection_project : "collection_id"
    projects ||--o{ collection_project : "project_id"
    projects ||--o{ boosts : "project_id"
    projects ||--o{ top_snapshots : "project_id"
    designer_profiles o|--o| projects : "pinned_project_id"

    users ||--o{ deals : "customer_id"
    users ||--o{ deals : "designer_id"
    projects ||--o{ deals : "project_id"
    tasks ||--o{ deals : "task_id"
    deals ||--o{ deal_status_history : "deal_id"
    deals ||--o{ messages : "deal_id"
    deals ||--o| reviews : "deal_id"
    users ||--o{ reviews : "customer_id"
    users ||--o{ reviews : "designer_id"

    users ||--o{ tasks : "customer_id"
    cities ||--o{ tasks : "city_id"
    tasks ||--o{ task_responses : "task_id"
    users ||--o{ task_responses : "designer_id"

    users ||--o{ notification_settings : "user_id"
    users ||--o{ complaints : "reporter_id"

    post_categories ||--o{ posts : "category_id"
    users ||--o{ posts : "author_id"
    users ||--o{ comments : "user_id"

    users {
        bigint id PK
        string name
        string email UK
        string password
        string role
        string avatar
        bigint city_id FK
        string phone
        timestamp email_verified_at
        boolean is_blocked
        text block_reason
        string referral_code UK
        bigint referred_by FK
    }

    designer_profiles {
        bigint id PK
        bigint user_id UK
        string slug UK
        text bio
        tinyint experience_years
        json services
        string instagram
        boolean is_verified
        timestamp pro_until
        bigint pinned_project_id FK
        decimal rating
        int response_median_minutes
    }

    projects {
        bigint id PK
        bigint designer_id FK
        string title
        string slug UK
        text description
        bigint room_type_id FK
        bigint style_id FK
        bigint city_id FK
        decimal area_m2
        smallint duration_weeks
        bigint budget_min
        bigint budget_max
        string status
        text reject_reason
        boolean is_editors_choice
        int views_count
        int likes_count
        int favorites_count
        timestamp boosted_until
        timestamp published_at
        timestamp deleted_at
    }

    project_images {
        bigint id PK
        bigint project_id FK
        string path
        string thumb_path
        string kind
        boolean is_cover
        smallint sort
    }

    project_views {
        bigint id PK
        bigint project_id FK
        bigint user_id FK
        string ip_hash
        date viewed_on
    }

    deals {
        bigint id PK
        bigint customer_id FK
        bigint designer_id FK
        bigint project_id FK
        bigint task_id FK
        string status
        json brief
        text cancel_reason
        timestamp first_response_at
        timestamp completed_at
    }

    reviews {
        bigint id PK
        bigint deal_id UK
        bigint customer_id FK
        bigint designer_id FK
        tinyint rating
        text text
        string status
        text designer_reply
    }
```
