# Himachal Stay Control Center

Local admin URL: `http://localhost/control-center/`

## First login

Open the admin URL and create the one-time account for Vikesh Verma. The password
is hashed and is never stored as plain text.

## HubSpot

Create a HubSpot Private App with contact read/write permissions. In the control
center, open Integrations, enter the Private App token, enable HubSpot, and save.
Failed lead deliveries remain in the delivery log and can be retried.

## Google Sheets

Create a Google Sheet, open Extensions > Apps Script, and paste
`docs/google-sheets-app-script.gs`. Deploy it as a Web App running as the sheet
owner, copy its deployment URL, then save and enable Google Sheets in Integrations.

## Email

Local XAMPP does not provide a production mail relay. Keep email disabled locally.
On hosting, configure PHP mail delivery or an SMTP transport, then enable email.
Notifications are configured for `Info@himachalstay.in` and
`vikeshverma7@gmail.com`.

## Data

MariaDB database: `himachalstay_admin`

MySQL is the primary record. HubSpot and Google Sheets are synchronized
destinations; failures do not lose the original lead.
