import mysql.connector
import subprocess
import time

# Connect to the database
conn = mysql.connector.connect(
    host="localhost",
    user="root",
    password="",
    database="sd_interiors"
)

cursor = conn.cursor(dictionary=True)

# Fetch the latest service request
cursor.execute("SELECT * FROM service_requests ORDER BY created_at DESC LIMIT 1")
data = cursor.fetchone()
conn.close()

# If we got data, send an SMS
if data:
    # Build the message content
    message = (
        f"Hello {data['name']}, your design request was received!\n"
        f"Address: {data['address']}\n"
        f"Phone: {data['phone']}\n"
        f"Area: {data['area']} sq.m\n"
        f"Type: {data['property_type']}\n"
        f"Design Areas: {data['design_areas']}\n"
        f"Notes: {data['notes'] or 'None'}"
    )

    phone_number = data['phone']

    print(f"Sending SMS to {phone_number}...")
    print(f"Message:\n{message}")

    # Open messaging app for the number
    subprocess.run([
        "adb", "shell", "am", "start", "-a", "android.intent.action.SENDTO", "-d", f"sms:{phone_number}"
    ])
    time.sleep(2)

    # Tap on the message input field (adjust X and Y if needed)
    subprocess.run(["adb", "shell", "input", "tap", "500", "500"])
    time.sleep(1)

    for line in message.split('\n'):
        subprocess.run(["adb", "shell", "input", "text", line.replace(' ', '%s')])
        subprocess.run(["adb", "shell", "input", "keyevent", "66"])  # New line
        time.sleep(0.5)

    # Navigate to send button (D-pad right twice)
    subprocess.run(["adb", "shell", "input", "keyevent", "22"])
    subprocess.run(["adb", "shell", "input", "keyevent", "22"])

    # Press Enter to send
    subprocess.run(["adb", "shell", "input", "keyevent", "66"])

    print("✅ SMS sent successfully.")
else:
    print("❌ No data found to send.")
