# Gym Membership System - CS383 Final Project

A gym management system built as **4 Laravel microservices**. Each student owns one service and its own database.
Roles: **Admin**, **Trainer**, **Member**. Languages: **English and Arabic**. Template: **SB Admin** (Bootstrap 5).

| Student | Service | Port | Database tables |
|---|---|---|---|
| Wareef Alharbi | membership-service (main app: login, roles, pages, dashboards, API for apps) | 8000 | users, memberships, personal_access_tokens, api_logs |
| Bana Abdulmajeed | training-service | 8001 | workout_plans, request_logs |
| Amal Saleh | attendance-service | 8002 | attendance_records, request_logs |
| Aryam Jeli | payments-service (REST + SOAP) | 8003 | payments, request_logs |

Each service uses only its own database. Data from another service comes through its API.
Other folders: `third-party-app` (Gym Mobile App), `mcp-server` (for AI tools).

## Needed on each laptop

PHP 8.2 or newer (with `pdo_sqlite`), Composer. Python 3 only for the MCP server.

## Run everything on one laptop (testing)

```
setup.bat      (first time only)
start.bat
```

Open http://127.0.0.1:8000

## Run on 4 laptops (demo day)

1. All laptops join the same Wi-Fi. Each student runs `ipconfig` and writes down her IPv4 address.
2. Each student opens her service folder and runs `setup.bat` (first time only), then `start.bat`.
   `start.bat` runs `php artisan serve --host=0.0.0.0 --port=800X` so the other laptops can reach it.
   If Windows asks, allow PHP on **private networks** in the firewall.
3. On Wareef's laptop, edit `membership-service/.env` and put the IP addresses (not localhost):
   ```
   TRAINING_SERVICE_URL=http://192.168.1.21:8001
   ATTENDANCE_SERVICE_URL=http://192.168.1.22:8002
   PAYMENTS_SERVICE_URL=http://192.168.1.23:8003
   ```
   then run `php artisan config:clear` and start the service again.
4. On Bana's, Amal's and Aryam's laptops, edit the `.env` of the service and put the IP of Wareef's laptop:
   ```
   MEMBERSHIP_SERVICE_URL=http://192.168.1.20:8000
   ```
   then run `php artisan config:clear` and start the service again.
5. Check: `http://<ip>:8001/api/health` must answer `"status":"ok"`, and the **API Monitor** page (admin) shows the 3 services online.
6. Call 4 (service to Membership): open the status page of the service (`http://<ip>:8002/`) and press
   **Ask the Membership Service...**. It sends `GET /api/members/{id}` to Wareef's laptop and shows the JSON answer.
7. `SERVICE_KEY` must be the same in the 4 `.env` files.

To reset the test data, run `php artisan migrate:fresh --seed` in **all 4** services (the user ids must match).

## Test accounts (password: `password`)

| Role | Email |
|---|---|
| Admin | admin@gym.com |
| Trainer | trainer@gym.com, trainer2@gym.com, trainer3@gym.com |
| Member | member@gym.com, member2@gym.com ... member40@gym.com |

Seed data: 44 users, 54 memberships, 60 workout plans, 656 visits, 64 payments.

## APIs between the services (header `X-Service-Key`)

| Service | Endpoints |
|---|---|
| membership | GET /api/members, GET /api/members/{id}, GET /api/health |
| training | GET/POST /api/workout-plans, GET/PUT/DELETE /api/workout-plans/{id}, GET /api/stats, GET /api/health |
| attendance | GET/POST /api/attendance, GET/PUT/DELETE /api/attendance/{id}, PUT /api/attendance/{id}/check-out, GET /api/stats, GET /api/health |
| payments | GET/POST /api/payments, GET/PUT/DELETE /api/payments/{id}, GET /api/reports, POST /api/soap (SOAP), GET /api/soap/wsdl, GET /api/health |

Each API service has a status page at `http://<ip>:<port>/` with its endpoints and the last requests it received.

## SOAP service (Payments)

WSDL: `http://<ip>:8003/api/soap/wsdl`. Operation `GetMemberBalance(memberId)` returns totalPaid, totalPending, paymentsCount and lastPaymentDate in XML.
The member dashboard uses it.

## REST API for 3rd party apps (Laravel Sanctum tokens)

| Endpoint | Who |
|---|---|
| POST /api/v1/login (email, password) -> token | everyone |
| POST /api/v1/logout, GET /api/v1/me | logged in |
| GET /api/v1/my/membership | member |
| GET /api/v1/my/plans, GET /api/v1/my/visits | all roles (filtered by role) |
| GET /api/v1/my/payments | member, admin |
| GET /api/v1/stats | admin |

Send the token in the header `Authorization: Bearer <token>`.

**Gym Mobile App:** open `third-party-app/index.html` in a browser, write the server address (for example `http://192.168.1.20:8000`) and log in.

## MCP server (AI tools)

`mcp-server/gym_mcp.py` uses only the Python standard library. Example for Claude Desktop (`claude_desktop_config.json`):

```json
{
  "mcpServers": {
    "gym": {
      "command": "python",
      "args": ["C:\\gym-project\\mcp-server\\gym_mcp.py"],
      "env": { "GYM_SERVER": "http://192.168.1.20:8000", "GYM_EMAIL": "member@gym.com", "GYM_PASSWORD": "password" }
    }
  }
}
```

Tools: `my_membership`, `my_workout_plans`, `my_visits`, `my_payments`, `gym_stats` (admin account).
