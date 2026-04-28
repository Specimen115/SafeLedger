import sys
import os
import time
import mysql.connector
from reportlab.lib.pagesizes import letter
from reportlab.pdfgen import canvas
from reportlab.lib import colors

if len(sys.argv) < 2:
    print("Error: Missing user_id")
    sys.exit(1)

user_id = sys.argv[1]
from_date = sys.argv[2] if len(sys.argv) > 2 and sys.argv[2] != '' else '1970-01-01'
to_date = sys.argv[3] if len(sys.argv) > 3 and sys.argv[3] != '' else '2099-12-31'

try:
    db = mysql.connector.connect(host="127.0.0.1", user="root", password="", database="safeledger")
    cursor = db.cursor(dictionary=True)

    cursor.execute("SELECT account_number, full_name FROM users WHERE id = %s", (user_id,))
    user = cursor.fetchone()
    if not user:
        print("Error: User not found")
        sys.exit(1)

    account = user['account_number']
    name = user['full_name']

    query = """SELECT * FROM transactions 
               WHERE (sender_account = %s OR receiver_account = %s)
               AND DATE(created_at) >= %s AND DATE(created_at) <= %s
               ORDER BY created_at DESC"""
    cursor.execute(query, (account, account, from_date, to_date))
    rows = cursor.fetchall()

    timestamp = int(time.time())
    reports_dir = os.path.join(os.path.dirname(os.path.dirname(__file__)), 'reports')
    if not os.path.exists(reports_dir):
        os.makedirs(reports_dir)
        
    filename = f"report_{user_id}_{timestamp}.pdf"
    filepath = os.path.join(reports_dir, filename)

    c = canvas.Canvas(filepath, pagesize=letter)
    width, height = letter

    # Header
    c.setFont("Helvetica-Bold", 24)
    c.setFillColorRGB(0, 0.78, 0.58) # #00C896
    c.drawString(50, height - 50, "SafeLedger")
    
    c.setFont("Helvetica", 10)
    c.setFillColorRGB(0.5, 0.5, 0.5)
    c.drawString(width - 200, height - 50, f"Statement Period: {from_date} to {to_date}")

    c.setFont("Helvetica-Bold", 14)
    c.setFillColorRGB(0, 0, 0)
    c.drawString(50, height - 100, f"Account Holder: {name}")
    c.drawString(50, height - 120, f"Account Number: {account}")

    # Table Header
    c.setFont("Helvetica-Bold", 12)
    y_pos = height - 160
    c.drawString(50, y_pos, "Date")
    c.drawString(150, y_pos, "Description")
    c.drawString(350, y_pos, "Type")
    c.drawString(450, y_pos, "Amount (INR)")
    c.line(50, y_pos - 5, width - 50, y_pos - 5)

    y_pos -= 25
    c.setFont("Helvetica", 10)
    
    total_debit = 0
    total_credit = 0

    for r in rows:
        if y_pos < 50:
            c.showPage()
            y_pos = height - 50
            c.setFont("Helvetica", 10)
            
        date_str = r['created_at'].strftime("%Y-%m-%d %H:%M")
        desc = r['description'] or r['transaction_type'].capitalize()
        t_type = r['transaction_type']
        amt = float(r['amount'])
        
        is_debit = (r['sender_account'] == account)
        
        c.setFillColorRGB(0,0,0)
        c.drawString(50, y_pos, date_str[:10])
        c.drawString(150, y_pos, desc[:30])
        c.drawString(350, y_pos, t_type.capitalize())
        
        if is_debit:
            c.setFillColorRGB(0.8, 0, 0)
            c.drawString(450, y_pos, f"-{amt:.2f}")
            total_debit += amt
        else:
            c.setFillColorRGB(0, 0.6, 0)
            c.drawString(450, y_pos, f"+{amt:.2f}")
            total_credit += amt
            
        y_pos -= 20

    c.line(50, y_pos - 5, width - 50, y_pos - 5)
    y_pos -= 25
    c.setFont("Helvetica-Bold", 12)
    c.setFillColorRGB(0,0,0)
    c.drawString(250, y_pos, "Total Debit:")
    c.setFillColorRGB(0.8, 0, 0)
    c.drawString(350, y_pos, f"{total_debit:.2f}")
    
    y_pos -= 20
    c.setFillColorRGB(0,0,0)
    c.drawString(250, y_pos, "Total Credit:")
    c.setFillColorRGB(0, 0.6, 0)
    c.drawString(350, y_pos, f"{total_credit:.2f}")

    c.save()
    print(filepath)

except Exception as e:
    print(f"Error: {str(e)}")
    sys.exit(1)
