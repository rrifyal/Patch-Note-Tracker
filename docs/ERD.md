# ERD — Patch Note Tracker

## 1. Skema saat ini (sudah diimplementasikan)

```mermaid
erDiagram
    GAMES ||--o{ PATCH_NOTES : "memiliki"
    PATCH_NOTES ||--o{ GAME_CHANGES : "memiliki"

    GAMES {
        bigint id PK
        varchar nama
        varchar genre "nullable"
        varchar developer "nullable"
        varchar gambar "nullable — URL/data URI cover"
        timestamp created_at
        timestamp updated_at
    }

    PATCH_NOTES {
        bigint id PK
        bigint game_id FK "→ games.id, cascade delete"
        varchar versi
        date tanggal_rilis
        varchar judul
        text ringkasan "nullable"
        timestamp created_at
        timestamp updated_at
    }

    GAME_CHANGES {
        bigint id PK
        bigint patch_note_id FK "→ patch_notes.id, cascade delete"
        enum tipe "buff | nerf | fix | fitur_baru"
        varchar target "nullable — nama hero/item"
        text deskripsi
        timestamp created_at
        timestamp updated_at
    }
```

**Kardinalitas**

| Relasi | Tipe | Keterangan |
|---|---|---|
| `games` → `patch_notes` | 1 : N | Satu game punya banyak patch note; hapus game → semua patch note ikut terhapus (cascade) |
| `patch_notes` → `game_changes` | 1 : N | Satu patch note punya banyak perubahan; hapus patch note → semua perubahan ikut terhapus (cascade) |

> Tabel bawaan Laravel (`users`, `password_reset_tokens`, `sessions`, `cache`, `jobs`) tidak tergambar di atas karena bukan bagian dari domain aplikasi.

## 2. Rencana setelah perbaikan ownership (belum diterapkan)

```mermaid
erDiagram
    USERS ||--o{ GAMES : "memiliki"
    GAMES ||--o{ PATCH_NOTES : "memiliki"
    PATCH_NOTES ||--o{ GAME_CHANGES : "memiliki"

    USERS {
        bigint id PK
        varchar name
        varchar email UK
        varchar password
        timestamp created_at
        timestamp updated_at
    }

    GAMES {
        bigint id PK
        bigint user_id FK "→ users.id, cascade delete"
        varchar nama
        varchar genre "nullable"
        varchar developer "nullable"
        text gambar "nullable"
        timestamp created_at
        timestamp updated_at
    }

    PATCH_NOTES {
        bigint id PK
        bigint game_id FK "→ games.id, cascade delete"
        varchar versi
        date tanggal_rilis
        varchar judul
        text ringkasan "nullable"
        timestamp created_at
        timestamp updated_at
    }

    GAME_CHANGES {
        bigint id PK
        bigint patch_note_id FK "→ patch_notes.id, cascade delete"
        enum tipe "buff | nerf | fix | fitur_baru"
        varchar target "nullable"
        text deskripsi
        timestamp created_at
        timestamp updated_at
    }
```

Dengan tambahan `user_id`, keempat tabel domain saling terhubung:
`users` → `games` → `patch_notes` → `game_changes`.
