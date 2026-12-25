"""Lightweight anomaly detection microservice (SRS FR-6).
Run:  python anomaly_service.py        (listens on http://127.0.0.1:5001)
Then set ANOMALY_SERVICE_URL=http://127.0.0.1:5001 in Laravel .env
If this service is off, Laravel automatically uses its PHP fallback rules.
Only flags for human review; never approves/rejects anything.
"""
import json
from http.server import BaseHTTPRequestHandler, HTTPServer

def check(p):
    score, reasons = 0, []
    history = p.get("department_history", [])
    total = float(p.get("total_amount", 0))
    if len(history) >= 3:
        avg = sum(history) / len(history)
        if avg > 0 and total > 3 * avg:
            score += 40; reasons.append("Amount is more than 3x the department average")
    recent = [n.lower().strip() for n in p.get("recent_item_names", [])]
    for item in p.get("items", []):
        qty = int(item.get("quantity", 0)); name = item.get("item_name", "")
        if qty > 1000:
            score += 40; reasons.append(f"Unusually large quantity for {name}")
        elif qty > 100:
            score += 20; reasons.append(f"Large quantity for {name}")
        if name.lower().strip() in recent:
            score += 30; reasons.append(f"Possible duplicate request for {name} within 7 days")
    if total > 500000:
        score += 20; reasons.append("Very high total amount")
    return {"score": min(score, 100), "is_flagged": score >= 40, "reasons": reasons}

class Handler(BaseHTTPRequestHandler):
    def do_POST(self):
        if self.path != "/check":
            self.send_response(404); self.end_headers(); return
        length = int(self.headers.get("Content-Length", 0))
        payload = json.loads(self.rfile.read(length) or b"{}")
        body = json.dumps(check(payload)).encode()
        self.send_response(200)
        self.send_header("Content-Type", "application/json")
        self.send_header("Content-Length", str(len(body)))
        self.end_headers(); self.wfile.write(body)
    def log_message(self, *args): pass

if __name__ == "__main__":
    print("Anomaly service on http://127.0.0.1:5001")
    HTTPServer(("127.0.0.1", 5001), Handler).serve_forever()
