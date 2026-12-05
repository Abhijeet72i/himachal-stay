/**
 * Himachal Stay lead receiver for Google Sheets.
 *
 * 1. Create a Google Sheet and open Extensions > Apps Script.
 * 2. Paste this file, save, then Deploy > New deployment > Web app.
 * 3. Execute as: Me. Access: Anyone.
 * 4. Copy the deployment URL into Control Center > Integrations.
 */
const SHEET_NAME = 'Website Leads';

function doPost(event) {
  const data = JSON.parse(event.postData.contents || '{}');
  const spreadsheet = SpreadsheetApp.getActiveSpreadsheet();
  let sheet = spreadsheet.getSheetByName(SHEET_NAME);

  if (!sheet) {
    sheet = spreadsheet.insertSheet(SHEET_NAME);
    sheet.appendRow([
      'Lead ID', 'Received At', 'Name', 'Email', 'Phone',
      'Source', 'Service', 'Destination', 'Message'
    ]);
    sheet.setFrozenRows(1);
  }

  sheet.appendRow([
    data.id || '',
    data.created_at || new Date(),
    data.name || '',
    data.email || '',
    data.phone || '',
    data.source || '',
    data.service || '',
    data.destination || '',
    data.message || ''
  ]);

  return ContentService
    .createTextOutput(JSON.stringify({ ok: true }))
    .setMimeType(ContentService.MimeType.JSON);
}
