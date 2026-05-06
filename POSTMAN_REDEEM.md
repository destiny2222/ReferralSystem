# Redeem Referral Code - Postman Guide

## Base URL
```
http://localhost:8000
```

---

## Authentication

All API requests require an API key. Set it in Postman under the **Authorization** tab:

| Field | Value |
|-------|-------|
| Type | **Bearer Token** |
| Token | your value from `REFERRAL_API_KEY` in `.env` |

Alternatively, add it as a header manually:
```
X-API-Key: your-api-key
```

---

## Redeem a Referral Code

### Request

| Property | Value |
|----------|-------|
| **Method** | `POST` |
| **URL** | `http://localhost:8000/api/v1/codes/redeem` |
| **Header** | `Authorization: Bearer <your-api-key>` |
| **Header** | `Content-Type: application/json` |
| **Header** | `Accept: application/json` |

Send the referral code string in the JSON body when the user has one. You do not need the numeric database ID.

### Body (raw JSON)

```json
{
    "code": "ABC12345",
    "referred_user_id": "user-123",
    "referred_user_name": "John Doe",
    "app_identifier": "my-app",
    "metadata": {
        "plan": "basic",
        "source": "signup-page"
    }
}
```

All fields are optional. If the user does not have a referral code during registration, send no `code` or send an empty body:

```json
{}
```

| Field | Type | Required | Description |
|-------|------|----------|-------------|
| `code` | string | No | Referral code to redeem, if the user has one |
| `referred_user_id` | string | No | ID of the user who used the code in your app |
| `referred_user_name` | string | No | Display name of that user |
| `app_identifier` | string | No | Name/slug of your application |
| `metadata` | object | No | Any extra key-value data you want to store |

---

## Responses

### 200 OK - Success

```json
{
    "message": "Referral code redeemed successfully.",
    "usage": {
        "id": 1,
        "referral_code_id": 1,
        "referred_user_id": "user-123",
        "referred_user_name": "John Doe",
        "app_identifier": "my-app",
        "metadata": {
            "plan": "basic",
            "source": "signup-page"
        },
        "created_at": "2026-05-06T14:00:00+00:00"
    },
    "referral_code": {
        "id": 1,
        "code": "ABC12345",
        "user_id": "ext-user-99",
        "owner_name": "Jane Smith",
        "type": "standard",
        "usage_limit": 10,
        "usage_count": 1,
        "is_active": true,
        "is_redeemable": true,
        "expires_at": null,
        "created_at": "2026-05-06T12:00:00+00:00",
        "updated_at": "2026-05-06T14:00:00+00:00"
    }
}
```

### 200 OK - No referral code provided

No usage record is created.

```json
{
    "message": "No referral code provided.",
    "usage": null,
    "referral_code": null
}
```

### 422 Unprocessable - Code cannot be redeemed

Returned when the code is inactive, expired, or at its usage limit.

```json
{
    "message": "This referral code is inactive."
}
```

```json
{
    "message": "This referral code has expired."
}
```

```json
{
    "message": "This referral code has reached its usage limit."
}
```

### 401 Unauthorized - Bad or missing API key

```json
{
    "message": "Unauthorized. Invalid or missing API key."
}
```

### 404 Not Found - Referral code does not exist

```json
{
    "message": "Referral code not found."
}
```

---

## Quick Postman Setup Steps

1. Open Postman -> **New Request**
2. Set method to **POST**
3. Enter URL: `http://localhost:8000/api/v1/codes/redeem`
4. Go to **Headers** tab -> add:
   - `Accept` -> `application/json`
   - `Content-Type` -> `application/json`
5. Go to **Authorization** tab -> select **Bearer Token** -> paste your `REFERRAL_API_KEY`
6. Go to **Body** tab -> select **raw** -> select **JSON** from the dropdown
7. Paste the JSON body
8. Click **Send**

---

## Testing All Scenarios

| Scenario | Setup | Expected Status |
|----------|-------|-----------------|
| Valid redeem | Active code, under limit, not expired | `200` |
| Inactive code | Set `is_active = false` in admin | `422` |
| Expired code | Set `expires_at` to a past date | `422` |
| Limit reached | Set `usage_limit` equal to `usage_count` | `422` |
| Wrong API key | Use any wrong token | `401` |
| Bad referral code | Use a non-existent `code` in the body | `404` |
