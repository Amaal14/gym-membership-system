"""
MCP server for the Gym Membership System.

It lets AI tools (for example Claude Desktop) use the system: the AI calls the tools below,
and every tool calls the REST API of the Membership service (/api/v1) with a token.
It uses only the Python standard library, so there is nothing to install.

Settings (environment variables):
    GYM_SERVER    url of the Membership service, for example http://192.168.1.10:8000
    GYM_EMAIL     the account to log in with
    GYM_PASSWORD  its password

The AI only sees what this account's role can see (the API checks the role).
"""
import json
import os
import sys
import urllib.error
import urllib.request

SERVER = os.environ.get("GYM_SERVER", "http://127.0.0.1:8000").rstrip("/")
EMAIL = os.environ.get("GYM_EMAIL", "member@gym.com")
PASSWORD = os.environ.get("GYM_PASSWORD", "password")
token = None

TOOLS = [
    {"name": "my_membership", "path": "my/membership",
     "description": "The current membership of the logged in member: type, start date, end date and status."},
    {"name": "my_workout_plans", "path": "my/plans",
     "description": "Workout plans with exercises. A member gets her plans, a trainer the plans she made, the admin all plans."},
    {"name": "my_visits", "path": "my/visits",
     "description": "Gym visits (check in and check out times). A member gets her own visits."},
    {"name": "my_payments", "path": "my/payments",
     "description": "Payments (amount, date, method, status). A member gets her own payments, the admin all payments."},
    {"name": "gym_stats", "path": "stats",
     "description": "Main numbers of the gym: members, memberships, visits, plans and money. Admin account only."},
]


def call_api(method, path, body=None):
    """Sends one request to the REST API and returns the JSON answer."""
    headers = {"Accept": "application/json", "Content-Type": "application/json"}
    if token:
        headers["Authorization"] = "Bearer " + token
    data = json.dumps(body).encode() if body is not None else None
    request = urllib.request.Request(SERVER + "/api/v1/" + path, data=data, headers=headers, method=method)
    try:
        with urllib.request.urlopen(request, timeout=15) as response:
            return json.loads(response.read())
    except urllib.error.HTTPError as e:
        raise RuntimeError(f"API error {e.code}: {e.read().decode()[:300]}")
    except urllib.error.URLError as e:
        raise RuntimeError(f"Cannot reach the gym server at {SERVER}: {e.reason}")


def login():
    global token
    answer = call_api("POST", "login", {"email": EMAIL, "password": PASSWORD, "device": "MCP server"})
    token = answer["token"]


def run_tool(name, arguments):
    tool = next((t for t in TOOLS if t["name"] == name), None)
    if tool is None:
        raise RuntimeError("Unknown tool: " + name)
    if token is None:
        login()
    result = call_api("GET", tool["path"])
    # visits can be many, so the AI gets the newest ones only
    if name == "my_visits" and isinstance(result.get("data"), list):
        limit = int(arguments.get("limit", 20))
        result["data"] = result["data"][:limit]
    return json.dumps(result, ensure_ascii=False, indent=1)


def tool_list():
    tools = []
    for t in TOOLS:
        schema = {"type": "object", "properties": {}}
        if t["name"] == "my_visits":
            schema["properties"]["limit"] = {"type": "integer", "description": "How many visits (newest first). Default 20."}
        tools.append({"name": t["name"], "description": t["description"], "inputSchema": schema})
    return tools


def handle(message):
    """Answers one JSON-RPC message from the AI tool. Returns None for notifications."""
    method = message.get("method")
    params = message.get("params") or {}

    if method == "initialize":
        result = {
            "protocolVersion": params.get("protocolVersion", "2025-06-18"),
            "capabilities": {"tools": {}},
            "serverInfo": {"name": "gym-membership-system", "version": "1.0.0"},
        }
    elif method == "tools/list":
        result = {"tools": tool_list()}
    elif method == "tools/call":
        try:
            text = run_tool(params.get("name"), params.get("arguments") or {})
            result = {"content": [{"type": "text", "text": text}], "isError": False}
        except Exception as e:  # the error goes back to the AI as text
            result = {"content": [{"type": "text", "text": str(e)}], "isError": True}
    elif method == "ping":
        result = {}
    elif "id" not in message:
        return None  # a notification (for example notifications/initialized) needs no answer
    else:
        return {"jsonrpc": "2.0", "id": message["id"], "error": {"code": -32601, "message": "Method not found: " + str(method)}}

    return {"jsonrpc": "2.0", "id": message["id"], "result": result}


def main():
    # MCP over stdio: one JSON message per line in, one JSON message per line out
    for line in sys.stdin:
        line = line.strip()
        if not line:
            continue
        try:
            answer = handle(json.loads(line))
        except json.JSONDecodeError:
            answer = {"jsonrpc": "2.0", "id": None, "error": {"code": -32700, "message": "Parse error"}}
        if answer is not None:
            sys.stdout.write(json.dumps(answer, ensure_ascii=False) + "\n")
            sys.stdout.flush()


if __name__ == "__main__":
    main()
