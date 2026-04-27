# xAPI (TinCan) Integration - Quick Start Guide

## What's Been Added

You now have full xAPI (TinCan) SCORM support in PAÉLO! This allows tracking of learning activities at a much more detailed level than traditional SCORM.

## Quick Start - 5 Minutes

### Step 1: Run Migration
```bash
php artisan migrate
```

### Step 2: Test the Demo
Visit: `http://your-site/xapi-demo.html`

Complete! The demo page lets you test all xAPI functionality.

### Step 3: Integrate with Your SCORM Package

Add this to your HTML file:
```html
<script src="/assets/js/paelo-xapi.js"></script>

<script>
  // Initialize when page loads
  window.addEventListener('DOMContentLoaded', async () => {
    await window.PAELOxAPI.initialize();
  });

  // When your quiz ends:
  async function submitQuiz(score) {
    await window.PAELOxAPI.recordCompletion(score, 100);
  }

  // For each question:
  async function checkAnswer(questionId, userAnswer) {
    const isCorrect = userAnswer === correctAnswer;
    await window.PAELOxAPI.recordAnswered(questionId, userAnswer, isCorrect);
  }
</script>
```

That's it! Your SCORM package now tracks learning in xAPI format.

## Files Created

| File | Purpose |
|------|---------|
| `app/Services/XAPIService.php` | Core xAPI service |
| `app/Http/Controllers/User/ScromController.php` | Updated with xAPI methods |
| `database/migrations/2026_04_21_000000_add_xapi_support_to_track_record.php` | Database schema |
| `public/assets/js/paelo-xapi.js` | JavaScript client library (required for integration) |
| `public/xapi-demo.html` | Interactive demo page |
| `docs/xapi-integration.md` | Complete technical reference |
| `docs/XAPI_SETUP.md` | Setup and installation guide |

## API Endpoints

```
POST   /track-record/xapi/initialize       Initialize session
POST   /track-record/xapi/statement        Store statement
GET    /track-record/xapi/statements/:id   Get all statements
GET    /track-record/xapi/summary/:id      Get statistics
POST   /track-record/xapi/completed        Record completion
```

## Common Methods

```javascript
// Initialize
await PAELOxAPI.initialize();

// Record actions
await PAELOxAPI.recordAnswered(questionId, answer, isCorrect);
await PAELOxAPI.recordCompletion(score, maxScore);
await PAELOxAPI.recordPassed(score, maxScore);
await PAELOxAPI.recordFailed(score, maxScore);
await PAELOxAPI.recordAttempted(activityId, activityName);
await PAELOxAPI.recordViewed();
await PAELOxAPI.recordComment(text);

// Get data
await PAELOxAPI.getStatements();        // All statements
await PAELOxAPI.getSummary();           // Statistics
```

## Format Changes

The SCORM package URL needs to include the track_record_id:

**Before:**
```
http://example.com/path/to/scorm/
```

**After:**
```
http://example.com/path/to/scorm/?track_record_id=123
```

Where `123` is the track record ID from PAÉLO.

## Data Stored

Each xAPI statement includes:
- **Actor** - Who did it (user info)
- **Verb** - Action (completed, answered, attempted, etc.)
- **Object** - What they did it with (activity, question, etc.)
- **Result** - Outcome (score, success/failure, etc.)
- **Context** - When and where (timestamp, registration ID)

## Browser Compatibility

Works on:
- Chrome/Edge 60+
- Firefox 55+
- Safari 11+
- Mobile browsers (iOS Safari, Chrome Mobile)

## Troubleshooting

**Statements not saving?**
- Check: `php artisan migrate` ran successfully
- Verify: Database has new `xapi_statements` column
- Look at: `storage/logs/laravel.log`

**Demo page not working?**
- Verify: File at `public/xapi-demo.html`
- Check: Track record ID in URL parameter
- Console: F12 to see error messages

**SCORM package not connecting?**
- Ensure: `paelo-xapi.js` is included
- Verify: `initialize()` is called
- Check: URL has `?track_record_id=123`

## Next Steps

1. Review the full documentation in `docs/xapi-integration.md`
2. Check out setup guide in `docs/XAPI_SETUP.md`
3. Try the demo at `/xapi-demo.html`
4. Integrate with your SCORM packages using `paelo-xapi.js`

## Return Value Examples

### Initialize Response
```json
{
  "success": true,
  "actor": {
    "objectType": "Agent",
    "mbox": "mailto:user@example.com",
    "name": "User Name"
  },
  "registration": "reg-abc123..."
}
```

### Statement Response
```json
{
  "success": true,
  "message": "Statement stored successfully"
}
```

### Summary Response
```json
{
  "success": true,
  "summary": {
    "total_statements": 45,
    "completed": true,
    "passed": true,
    "total_time_ms": 3600000,
    "score_raw": 85,
    "score_scaled": 0.85,
    "last_activity": "2026-04-21T10:45:00Z"
  }
}
```

## Performance Tips

✅ **DO:**
- Use async/await for non-blocking calls
- Initialize once per session
- Batch statements if needed
- Clean up old statements periodically

❌ **DON'T:**
- Wait for response before updating UI
- Send hundreds of statements per minute
- Store infinite statements without archiving
- Block user interaction on statement send

## Support

- **Documentation:** `docs/xapi-integration.md`
- **Setup Help:** `docs/XAPI_SETUP.md`
- **Test It:** `public/xapi-demo.html`
- **Code:** `app/Services/XAPIService.php`

---

**Ready to go!** Run `php artisan migrate` and visit `/xapi-demo.html` to test.
