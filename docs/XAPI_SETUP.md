# xAPI (TinCan) SCORM Integration - Setup Guide

## Overview

This document explains how to set up and use the new xAPI (TinCan/Tin Can) SCORM integration in PAÉLO. xAPI is a modern learning data standard that provides more detailed tracking compared to traditional SCORM formats.

## What's New

### New Files Created

1. **`app/Services/XAPIService.php`** - Core service for handling xAPI statements
2. **`app/Http/Controllers/User/ScromController.php`** - Updated with xAPI methods
3. **`database/migrations/2026_04_21_000000_add_xapi_support_to_track_record.php`** - Database schema updates
4. **`public/assets/js/paelo-xapi.js`** - JavaScript library for integration
5. **`public/xapi-demo.html`** - Interactive demo page
6. **`docs/xapi-integration.md`** - Complete technical documentation

### Modified Files

1. **`app/Models/TrackRecord.php`** - Added xAPI fillable columns
2. **`routes/train.php`** - Added xAPI endpoints

## Installation Steps

### 1. Update the Database

Run the migration to add xAPI columns to the `track_record` table:

```bash
php artisan migrate
```

This will add the following columns:
- `xapi_statements` - JSON storage for all xAPI statements
- `xapi_standard` - Tracks which standard is in use (SCORM/xAPI)
- `xapi_actor_id` - Links to the user
- `xapi_last_activity` - Timestamp of last activity

### 2. Clear Cache (recommended)

```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
```

### 3. Verify Installation

- Visit `http://your-site.com/xapi-demo.html` to test the demo
- Check that you can access the xAPI routes:
  - `POST /track-record/xapi/initialize`
  - `POST /track-record/xapi/statement`
  - `GET /track-record/xapi/statements/{id}`
  - `POST /track-record/xapi/completed`

## Usage

### For SCORM Content Developers

1. **Include the library** in your SCORM xAPI package:

```html
<script src="/assets/js/paelo-xapi.js"></script>
```

2. **Initialize on load**:

```javascript
window.addEventListener('DOMContentLoaded', async () => {
    // Gets track_record_id from URL parameter
    await window.PAELOxAPI.initialize();
});
```

3. **Record learning events**:

```javascript
// Record question answered
await window.PAELOxAPI.recordAnswered('question_1', 'answer_A', true);

// Record completion with score
await window.PAELOxAPI.recordCompletion(85, 100);

// Record custom activity
await window.PAELOxAPI.recordAttempted('activity_123', 'Quiz Module');
```

### For PAÉLO Administrators

1. **Deploy SCORM xAPI packages** as you normally would
2. **Pass track_record_id** as a URL parameter to SCORM content:
   ```
   https://your-site.com/scorm-content/?track_record_id=123
   ```
3. **Monitor learner progress** through PAÉLO's tracking interface
4. **View xAPI statements** via:
   - GET `/track-record/xapi/statements/{id}` - All statements
   - GET `/track-record/xapi/summary/{id}` - Statistics only

## API Endpoints

### Initialize Session
```
POST /track-record/xapi/initialize
Content-Type: application/json

{
    "track_record_id": 123
}
```

**Response:**
```json
{
    "success": true,
    "actor": {
        "objectType": "Agent",
        "mbox": "mailto:user@example.com",
        "name": "John Doe"
    },
    "registration": "reg-abc123def456"
}
```

### Send Statement
```
POST /track-record/xapi/statement
Content-Type: application/json

{
    "track_record_id": 123,
    "statement": {
        "actor": { ... },
        "verb": { ... },
        "object": { ... },
        "result": { ... }
    }
}
```

### Get All Statements
```
GET /track-record/xapi/statements/123
```

### Get Summary Statistics
```
GET /track-record/xapi/summary/123
```

### Record Completion
```
POST /track-record/xapi/completed

{
    "track_record_id": 123,
    "object": { ... },
    "result": { ... }
}
```

## JavaScript API Reference

### Initialization
```javascript
// Initialize with explicit ID
await PAELOxAPI.initialize(123);

// Initialize with URL parameter
await PAELOxAPI.initialize();
```

### Activity Recording
```javascript
// Record viewed
await PAELOxAPI.recordViewed();

// Record attempted
await PAELOxAPI.recordAttempted('activity_id', 'Activity Name');

// Record question answered
await PAELOxAPI.recordAnswered('q1', 'answer_A', true);

// Record comment
await PAELOxAPI.recordComment('My feedback');

// Record passed
await PAELOxAPI.recordPassed(90, 100);

// Record failed
await PAELOxAPI.recordFailed(45, 100);

// Record completion
await PAELOxAPI.recordCompletion(85, 100);
```

### Data Retrieval
```javascript
// Get all statements
const data = await PAELOxAPI.getStatements();

// Get summary
const summary = await PAELOxAPI.getSummary();

// Send custom statement
await PAELOxAPI.sendStatement(customStatement);
```

## Backward Compatibility

xAPI data is automatically synchronized to SCORM format:

| xAPI Field | SCORM 1.2 | SCORM 2004 |
|---|---|---|
| `result.score.raw` | `cmi.core.score.raw` | `cmi.score.raw` |
| `result.success` | - | `cmi.success_status` |
| `result.completion` | `cmi.core.lesson_status` | `cmi.completion_status` |
| `result.duration` | `cmi.core.session_time` | `cmi.session_time` |

This means:
- Old SCORM packages continue to work
- xAPI data is stored for richer analytics
- Reports show unified data regardless of standard

## Troubleshooting

### Statements not saving

**Check:**
- Database migration ran successfully
- Table has `xapi_statements` column
- Laravel logs show no errors

**Solution:**
```bash
php artisan migrate
php artisan migrate:refresh (if needed, with backup)
```

### CSRF token errors

**Check:**
- Meta tag exists: `<meta name="csrf-token" content="...">`
- Request includes header: `X-CSRF-TOKEN: <token>`

**Solution:**
- Ensure your HTML includes CSRF meta tag
- Use `PAELOxAPI` library which handles this automatically

### Statements not visible in summary

**Check:**
- Statement format is valid xAPI v1.0.3
- `verb` and `result` fields are structured correctly
- Check `storage/logs/laravel.log` for errors

**Solution:**
- Use provided JavaScript library for correct formatting
- See `docs/xapi-integration.md` for statement structure

### Demo page not working

**Check:**
- File exists at: `public/xapi-demo.html`
- Can access: `http://your-site/xapi-demo.html`
- JavaScript console for errors

**Solution:**
- Verify file was created correctly
- Check browser console (F12)
- Ensure track_record_id is in URL: `?track_record_id=123`

## Performance Considerations

### Statement Storage

- Each statement is stored as JSON in database
- For high-volume tracking, implement periodic archiving
- Use `getSummary()` for large datasets instead of `getStatements()`

### Recommended Limits

- Send statements asynchronously (don't block UI)
- Batch statements every 5-10 seconds if possible
- Maximum ~1000 statements per track record before archiving

### Optimization Tips

```javascript
// ✅ Good - Async, non-blocking
async function recordWithoutWaiting() {
    PAELOxAPI.sendStatement(statement)
        .catch(err => console.error('Failed to send:', err));
    // Continue with UI updates
}

// ❌ Avoid - Blocking, slower
await PAELOxAPI.sendStatement(statement);
// UI updates only after response

// ✅ Good - Batch statements
const statements = [/* array of statements */];
for (const stmt of statements) {
    PAELOxAPI.sendStatement(stmt).catch(err => {});
}

// Send completion summary at end
await PAELOxAPI.recordCompletion(finalScore, 100);
```

## Common Use Cases

### 1. Simple Quiz Integration

```javascript
// Initialize
await PAELOxAPI.initialize();

// Per question
await PAELOxAPI.recordAnswered(qId, userAnswer, isCorrect);

// On completion
await PAELOxAPI.recordCompletion(score, 100);
```

### 2. Video Tracking

```javascript
// On video play
PAELOxAPI.recordViewed();

// On video section completed
PAELOxAPI.recordAttempted('video_section_1', 'Introduction');

// On finish
PAELOxAPI.recordCompletion(100, 100);
```

### 3. Course Progress

```javascript
// Each lesson completed
PAELOxAPI.recordAttempted(`lesson_${num}`, lessonTitle);

// Final assessment
PAELOxAPI.recordAnswered(qId, answer, correct);

// Course end
PAELOxAPI.recordPassed(finalScore, 100);
```

## Support & Documentation

- **Technical Docs:** See `docs/xapi-integration.md`
- **API Reference:** See inline comments in `app/Services/XAPIService.php`
- **Examples:** Visit `/xapi-demo.html` for live examples
- **xAPI Spec:** https://github.com/adlnet/xAPI-Spec

## Rollback

To remove xAPI support (if needed):

```bash
# Rollback migration
php artisan migrate:rollback

# Or if you need to rollback to specific point:
php artisan migrate --step=1
```

## Notes

- xAPI statements are immutable once created
- Use timestamps to correlate statements with user actions
- Statements are automatically timestamped when stored
- All data is stored in JSON for flexibility and scalability

## Support

For issues or questions:

1. Check `storage/logs/laravel.log`
2. Review `docs/xapi-integration.md`
3. Test using `/xapi-demo.html`
4. Check browser console for client-side errors

---

**Version:** 1.0.0  
**Last Updated:** April 21, 2026  
**Compatible With:** PAÉLO v2024+, SCORM xAPI packages, Articulate Storyline, Captivate, etc.
