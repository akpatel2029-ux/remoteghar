/**
 * RemoteGhar — Google Sheets Database Sync Webhook
 * Matches App\Services\GoogleSheetSyncService
 *
 * Deployment steps:
 * 1. Open Extensions -> Apps Script in your Google Sheet.
 * 2. Paste this code and save.
 * 3. Run `setupAllSheets()` once to create all 8 tabs and authorize permissions.
 * 4. Deploy -> New deployment -> Web app -> Execute as: Me -> Who has access: Anyone.
 * 5. Copy the Web App URL into Admin Panel -> Web Settings -> Google Sheet Web App URL.
 */

const SPREADSHEET_ID = '1JKC1KJiuZUhWyfQtYcXTlhwEKc58FObFR1dGv2nFm5Y';

const SHEET_SCHEMAS = {
  Projects: [
    'ID', 'Title', 'Category', 'Language', 'Service Type', 'Task Rate',
    'Status', 'Start Date', 'End Date', 'Deadline', 'WhatsApp Group Link',
    'Community Name', 'Openings', 'Description', 'Updated At'
  ],
  UpcomingTasks: [
    'ID', 'Project ID', 'Title', 'Due Date', 'Priority', 'Status',
    'Description', 'Updated At'
  ],
  TeamMembers: [
    'ID', 'Name', 'Role', 'Type', 'Image', 'Bio',
    'Sort Order', 'Active', 'Updated At'
  ],
  VendorApplications: [
    'ID', 'Name', 'Email', 'WhatsApp', 'Experience', 'Team Size',
    'Skills', 'Message', 'Status', 'Admin Note', 'Created At'
  ],
  Queries: [
    'ID', 'Name', 'Contact', 'Project Name', 'Question',
    'Admin Answer', 'Status', 'Public', 'Created At'
  ],
  Feedbacks: [
    'ID', 'Name', 'Role', 'Rating', 'Message', 'Approved', 'Created At'
  ],
  Subscribers: [
    'ID', 'Email', 'Mobile', 'Subscribed At'
  ],
  SiteSettings: [
    'Key', 'Value', 'Updated At'
  ]
};

/**
 * Run once manually from Apps Script Editor to initialize all 8 sheets.
 */
function setupAllSheets() {
  const ss = getSpreadsheet();
  Object.keys(SHEET_SCHEMAS).forEach(function (tabName) {
    ensureTab(ss, tabName, SHEET_SCHEMAS[tabName]);
  });
  Logger.log('All 8 sheets initialized successfully.');
}

function getSpreadsheet() {
  const active = SpreadsheetApp.getActiveSpreadsheet();
  if (active) {
    return active;
  }
  return SpreadsheetApp.openById(SPREADSHEET_ID);
}

function ensureTab(ss, tabName, headers) {
  let sheet = ss.getSheetByName(tabName);
  let isNew = false;

  if (!sheet) {
    sheet = ss.insertSheet(tabName);
    isNew = true;
  }

  if (headers && headers.length > 0) {
    const existingHeaders = sheet.getRange(1, 1, 1, headers.length).getValues()[0];
    const headersMatch = headers.every(function (h, i) {
      return existingHeaders[i] === h;
    });

    if (isNew || !headersMatch) {
      sheet.getRange(1, 1, 1, headers.length)
        .setValues([headers])
        .setFontWeight('bold')
        .setBackground('#047857')
        .setFontColor('#ffffff');
      sheet.setFrozenRows(1);
    }
  }

  return sheet;
}

function normalizeRow(row, length) {
  const normalized = [];
  for (let i = 0; i < length; i++) {
    const val = (row && row[i] !== undefined && row[i] !== null) ? row[i] : '';
    normalized.push(val);
  }
  return normalized;
}

function jsonResponse(payload) {
  return ContentService
    .createTextOutput(JSON.stringify(payload))
    .setMimeType(ContentService.MimeType.JSON);
}

function doGet() {
  return jsonResponse({
    status: 'ok',
    message: 'RemoteGhar Google Sheet DB Webhook is active.',
    sheets: Object.keys(SHEET_SCHEMAS)
  });
}

function doPost(e) {
  const lock = LockService.getScriptLock();
  if (!lock.tryLock(15000)) {
    return jsonResponse({ status: 'error', message: 'Server busy, please retry.' });
  }

  try {
    const raw = (e && e.postData && e.postData.contents) ? e.postData.contents : '{}';
    const payload = JSON.parse(raw);
    const ss = getSpreadsheet();

    if (payload.action === 'full_sync' && payload.data && typeof payload.data === 'object') {
      const syncedTabs = [];

      Object.keys(SHEET_SCHEMAS).forEach(function (tabName) {
        const headers = SHEET_SCHEMAS[tabName];
        const rows = Array.isArray(payload.data[tabName]) ? payload.data[tabName] : [];
        const sheet = ensureTab(ss, tabName, headers);

        const lastRow = sheet.getLastRow();
        const clearCols = Math.max(sheet.getLastColumn(), headers.length);
        if (lastRow > 1) {
          sheet.getRange(2, 1, lastRow - 1, clearCols).clearContent();
        }

        if (rows.length > 0) {
          const normalized = rows.map(function (r) {
            return normalizeRow(r, headers.length);
          });
          sheet.getRange(2, 1, normalized.length, headers.length).setValues(normalized);
        }

        syncedTabs.push(tabName);
      });

      SpreadsheetApp.flush();
      return jsonResponse({
        status: 'ok',
        action: 'full_sync',
        synced_tabs: syncedTabs
      });
    }

    if (payload.action === 'append_row' && payload.sheet && Array.isArray(payload.row)) {
      const headers = SHEET_SCHEMAS[payload.sheet];
      if (!headers) {
        return jsonResponse({ status: 'error', message: 'Unknown sheet: ' + payload.sheet });
      }

      const sheet = ensureTab(ss, payload.sheet, headers);
      const rowData = normalizeRow(payload.row, headers.length);
      sheet.appendRow(rowData);

      SpreadsheetApp.flush();
      return jsonResponse({
        status: 'ok',
        action: 'append_row',
        sheet: payload.sheet
      });
    }

    return jsonResponse({ status: 'error', message: 'Invalid action payload' });
  } catch (err) {
    return jsonResponse({
      status: 'error',
      message: err && err.message ? err.message : String(err)
    });
  } finally {
    lock.releaseLock();
  }
}
