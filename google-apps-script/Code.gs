/**
 * Remote Ghar AI — Full 18-Table Database Sync, Upsert, Restore & Email Webhook (Google Apps Script)
 * Matches App\Services\GoogleSheetSyncService (Updated for Bharat-First Architecture + Feedbacks)
 *
 * Deployment steps:
 * 1. Open Extensions -> Apps Script in your Google Sheet.
 * 2. Paste this entire code and save.
 * 3. Run `setupAllSheets()` once to create/update all 18 tabs and authorize permissions (Sheets + MailApp).
 * 4. Deploy -> New deployment (or Manage deployments -> Edit) -> Web app -> Execute as: Me -> Who has access: Anyone.
 * 5. Copy the Web App URL into Admin Panel -> Settings -> Google Sheet Web App URL.
 */

const SPREADSHEET_ID = '1jUkiKyINuN46-TPYocTNsvK6bgl_UeSwJmNBLFxKTCQ';

const SHEET_SCHEMAS = {
  Users: [
    'ID', 'Name', 'Email', 'Password Hash', 'Is Admin', 'Role',
    'Phone', 'City', 'Languages', 'Skills', 'Tier',
    'Certification Level', 'UPI ID', 'Bio', 'Is Verified', 'Created At'
  ],
  Projects: [
    'ID', 'Title', 'Category', 'Language', 'Service Type', 'Task Rate',
    'Status', 'Start Date', 'End Date', 'Deadline', 'WhatsApp Group Link',
    'Community Name', 'Openings', 'Is Featured', 'Description', 'Updated At'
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
    'ID', 'Ticket ID', 'Name', 'Persona Type', 'Company', 'Service Interest',
    'Contact', 'Project Name', 'Question', 'Admin Answer', 'Status',
    'Public', 'Resolved At', 'Created At'
  ],
  Certifications: [
    'ID', 'User ID', 'Applicant Name', 'Applicant Email', 'Level',
    'Language', 'Project Name', 'Score', 'Status', 'Certificate Code',
    'Issued At', 'Created At'
  ],
  TaskAssignments: [
    'ID', 'User ID', 'Project ID', 'Task ID', 'Title', 'Instructions',
    'Status', 'Submission Text', 'Submission URL', 'QA Score',
    'Reviewer Notes', 'Payout Amount', 'Submitted At', 'Reviewed At', 'Created At'
  ],
  Payouts: [
    'ID', 'User ID', 'Amount', 'Method', 'Reference No', 'Status',
    'Notes', 'Paid At', 'Created At'
  ],
  Feedbacks: [
    'ID', 'Name', 'Role', 'Rating', 'Message', 'Approved', 'Created At'
  ],
  Subscribers: [
    'ID', 'Email', 'Mobile', 'Subscribed At'
  ],
  BlogPosts: [
    'ID', 'Slug', 'Title', 'Category', 'Language Tag', 'Excerpt',
    'Content', 'Author', 'Read Time', 'Published', 'Published At', 'Created At'
  ],
  GapAudits: [
    'ID', 'Prompt', 'Diagnosis', 'Recommended Service', 'Created At'
  ],
  PlatformNotifications: [
    'ID', 'User ID', 'Title', 'Message', 'Type', 'Is Read', 'Created At'
  ],
  SiteSettings: [
    'Key', 'Value', 'Updated At'
  ],
  Leads: [
    'ID', 'Name', 'Phone', 'Email', 'City', 'Source',
    'Assigned To', 'Status', 'Notes', 'Call Count', 'Last Called At', 'Created By', 'Created At'
  ],
  MailLogs: [
    'ID', 'To Email', 'Subject', 'Type', 'Driver', 'Status', 'Error Message', 'Created At'
  ],
  PaymentDetails: [
    'ID', 'Name', 'Email', 'WhatsApp', 'UPI ID', 'Bank Account', 'IFSC Code', 'Project Name', 'Notes', 'Status', 'Admin Note', 'Created At'
  ],
  VendorTeamMembers: [
    'ID', 'Vendor User ID', 'Name', 'Phone', 'Email', 'Role', 'Skills', 'UPI ID', 'Bank Account', 'IFSC Code', 'Active', 'Created At'
  ],
  VendorWorkEntries: [
    'ID', 'Vendor User ID', 'Team Member ID', 'Project ID', 'Worker Name', 'Worker UPI', 'Work Title', 'Work Data', 'Work Date', 'Amount', 'Payment Status', 'UTR Ref', 'Paid At', 'Notes', 'Created At'
  ],
  TranscriptionJobs: [
    'ID', 'Audio ID', 'Original Filename', 'Language', 'Language Code', 'Duration', 'Status', 'Provider', 'Result JSON', 'Error Message', 'Created At'
  ],
  TranscriptionTasks: [
    'ID', 'Transcription Job ID', 'Segment ID', 'Start', 'End', 'Duration Seconds', 'Speaker ID', 'Original Text', 'Corrected Text', 'Hourly Rate', 'Earned Amount', 'Assigned User ID', 'Share Token', 'Status', 'Submitted At', 'Reviewed At', 'Created At'
  ],
  TranscriptionClientMails: [
    'ID', 'Client Email', 'Client Name', 'Subject', 'Message', 'Job IDs JSON', 'Audio IDs', 'Audio Links JSON', 'JSON Filenames', 'Status', 'Driver', 'Error Message', 'Sent At'
  ]
};

/**
 * Run once manually from Apps Script Editor to initialize all 15 sheets.
 */
function setupAllSheets() {
  const ss = getSpreadsheet();
  Object.keys(SHEET_SCHEMAS).forEach(function (tabName) {
    ensureTab(ss, tabName, SHEET_SCHEMAS[tabName]);
  });
  Logger.log('Mail quota: ' + MailApp.getRemainingDailyQuota());
  Logger.log('All 18 Remote Ghar AI sheets initialized successfully.');
}

/**
 * Optional: Run this once in Apps Script Editor to verify email delivery.
 */
function testSendEmail() {
  MailApp.sendEmail({
    to: 'chatzonehelp@gmail.com',
    subject: 'Remote Ghar AI — Apps Script Mail Test',
    name: 'Remote Ghar AI',
    htmlBody: '<h2>Remote Ghar AI</h2><p>Google Apps Script email delivery is working!</p>'
  });
  Logger.log('Test email sent successfully.');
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
        .setBackground('#0f0f24')
        .setFontColor('#fe5015');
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

function doGet(e) {
  const action = (e && e.parameter && e.parameter.action) ? e.parameter.action : '';
  if (action === 'restore_all') {
    return jsonResponse(readAllSheetsData());
  }
  return jsonResponse({
    status: 'ok',
    message: 'Remote Ghar AI Google Sheet DB & Mail Webhook is active (18 tables).',
    spreadsheet_url: 'https://docs.google.com/spreadsheets/d/' + SPREADSHEET_ID + '/edit',
    sheets: Object.keys(SHEET_SCHEMAS)
  });
}

function readAllSheetsData() {
  const ss = getSpreadsheet();
  const data = {};
  Object.keys(SHEET_SCHEMAS).forEach(function (tabName) {
    const sheet = ss.getSheetByName(tabName);
    if (!sheet || sheet.getLastRow() <= 1) {
      data[tabName] = [];
      return;
    }
    const headers = SHEET_SCHEMAS[tabName];
    const values = sheet.getRange(2, 1, sheet.getLastRow() - 1, headers.length).getValues();
    data[tabName] = values;
  });
  return { status: 'ok', action: 'restore_all', data: data };
}

function findRowIndexByKey(sheet, key) {
  const lastRow = sheet.getLastRow();
  if (lastRow <= 1) return -1;
  const keys = sheet.getRange(2, 1, lastRow - 1, 1).getValues();
  const needle = String(key);
  for (let i = 0; i < keys.length; i++) {
    if (String(keys[i][0]) === needle) {
      return i + 2; // 1-indexed sheet row
    }
  }
  return -1;
}

function doPost(e) {
  const lock = LockService.getScriptLock();
  if (!lock.tryLock(20000)) {
    return jsonResponse({ status: 'error', message: 'Server busy, please retry.' });
  }

  try {
    const raw = (e && e.postData && e.postData.contents) ? e.postData.contents : '{}';
    const payload = JSON.parse(raw);
    const ss = getSpreadsheet();

    // 1. Full Database Sync (All 15 Tables)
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

    // 2. Append Single Row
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

    // 3. Upsert Single Row (Update by ID/Key in Column A, or Append if not found)
    if (payload.action === 'upsert_row' && payload.sheet && Array.isArray(payload.row)) {
      const headers = SHEET_SCHEMAS[payload.sheet];
      if (!headers) {
        return jsonResponse({ status: 'error', message: 'Unknown sheet: ' + payload.sheet });
      }

      const sheet = ensureTab(ss, payload.sheet, headers);
      const rowData = normalizeRow(payload.row, headers.length);
      const key = rowData[0];
      const existingRow = (key !== '' && key !== null && key !== undefined)
        ? findRowIndexByKey(sheet, key)
        : -1;

      if (existingRow > 1) {
        sheet.getRange(existingRow, 1, 1, headers.length).setValues([rowData]);
      } else {
        sheet.appendRow(rowData);
      }

      SpreadsheetApp.flush();
      return jsonResponse({
        status: 'ok',
        action: 'upsert_row',
        sheet: payload.sheet,
        updated: existingRow > 1
      });
    }

    // 4. Delete Single Row by ID/Key in Column A
    if (payload.action === 'delete_row' && payload.sheet && payload.id !== undefined) {
      const headers = SHEET_SCHEMAS[payload.sheet];
      if (!headers) {
        return jsonResponse({ status: 'error', message: 'Unknown sheet: ' + payload.sheet });
      }

      const sheet = ensureTab(ss, payload.sheet, headers);
      const existingRow = findRowIndexByKey(sheet, payload.id);
      if (existingRow > 1) {
        sheet.deleteRow(existingRow);
        SpreadsheetApp.flush();
      }

      return jsonResponse({
        status: 'ok',
        action: 'delete_row',
        sheet: payload.sheet,
        deleted: existingRow > 1
      });
    }

    // 5. Restore Full Database from Google Sheet
    if (payload.action === 'restore_all') {
      return jsonResponse(readAllSheetsData());
    }

    // 6. Send Email via Google Apps Script (HTTPS fallback / guaranteed delivery)
    if (payload.action === 'send_email' && payload.to && payload.subject && payload.htmlBody) {
      const mailOptions = {
        name: payload.senderName || 'Remote Ghar AI',
        htmlBody: payload.htmlBody
      };
      const blobs = [];
      if (Array.isArray(payload.attachments) && payload.attachments.length > 0) {
        payload.attachments.forEach(function (att) {
          if (att && att.name && att.base64) {
            const mime = att.mimeType || 'application/json';
            const decoded = Utilities.base64Decode(att.base64);
            blobs.push(Utilities.newBlob(decoded, mime, att.name));
          }
        });
      } else if (payload.attachmentName && payload.attachmentBase64) {
        const mime = payload.attachmentMimeType || 'application/pdf';
        const decoded = Utilities.base64Decode(payload.attachmentBase64);
        blobs.push(Utilities.newBlob(decoded, mime, payload.attachmentName));
      } else if (payload.attachmentName && payload.attachmentHtml) {
        blobs.push(Utilities.newBlob(payload.attachmentHtml, 'text/html', payload.attachmentName));
      }
      if (blobs.length > 0) {
        mailOptions.attachments = blobs;
      }
      MailApp.sendEmail(payload.to, payload.subject, 'Please view this email in an HTML-compatible client.', mailOptions);
      return jsonResponse({ status: 'ok', action: 'send_email', to: payload.to });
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
