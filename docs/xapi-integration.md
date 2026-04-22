# xAPI (TinCan) SCORM Integration Guide

## Overview

This guide explains how to integrate xAPI (TinCan) SCORM packages with the PAÉLO system. The xAPI standard is a modern learning data format that provides more flexibility than traditional SCORM.

## Files Created/Modified

### 1. **XAPIService** (`app/Services/XAPIService.php`)
Core service for handling xAPI statements:
- Parse xAPI statements
- Store statements in database
- Extract learning data
- Calculate statistics
- Generate summaries

### 2. **ScromController** Updates (`app/Http/Controllers/User/ScromController.php`)
Added methods:
- `initializeXAPI()` - Initialize xAPI for a training session
- `storeXAPIStatement()` - Store individual xAPI statements
- `getXAPIStatements()` - Retrieve all statements for a record
- `getXAPISummary()` - Get statistics and summary
- `recordCompletion()` - Record when a user completes
- `updateTrackRecordFromXAPI()` - Sync xAPI data to SCORM format

### 3. **Database Migration** (`database/migrations/2026_04_21_000000_add_xapi_support_to_track_record.php`)
Adds columns:
- `xapi_statements` - JSON storage for statements
- `xapi_standard` - Mark which standard is used
- `xapi_actor_id` - Link to user
- `xapi_last_activity` - Track last update time

### 4. **Routes** (`routes/train.php`)
New endpoints:
```
POST   /track-record/xapi/initialize       - Initialize session
POST   /track-record/xapi/statement        - Store statement
GET    /track-record/xapi/statements/:id   - Retrieve all statements
GET    /track-record/xapi/summary/:id      - Get summary
POST   /track-record/xapi/completed        - Record completion
```

## API Endpoints

### Initialize xAPI Session
```
POST /track-record/xapi/initialize

Request:
{
    "track_record_id": 123,
    "manifest": { /* optional manifest data */ }
}

Response:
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

### Store xAPI Statement
```
POST /track-record/xapi/statement

Request:
{
    "track_record_id": 123,
    "statement": {
        "actor": { ... },
        "verb": { "id": "http://adlnet.gov/expapi/verbs/completed", "display": {...} },
        "object": { ... },
        "result": { "score": {...}, "completion": true },
        "timestamp": "2026-04-21T10:30:00Z"
    }
}

Response:
{
    "success": true,
    "message": "Statement stored successfully"
}
```

### Get All Statements
```
GET /track-record/xapi/statements/123

Response:
{
    "success": true,
    "statements": [ /* array of statements */ ],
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

### Get Summary Statistics
```
GET /track-record/xapi/summary/123

Response:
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
    },
    "verb_counts": {
        "http://adlnet.gov/expapi/verbs/completed": 1,
        "http://adlnet.gov/expapi/verbs/commented": 5
    }
}
```

### Record Completion
```
POST /track-record/xapi/completed

Request:
{
    "track_record_id": 123,
    "object": { /* optional custom object */ },
    "result": { /* optional custom result */ }
}

Response:
{
    "success": true,
    "statement": { /* the created statement */ },
    "message": "Completion recorded successfully"
}
```

## Common xAPI Verbs

| Verb ID | Display | Use Case |
|---------|---------|----------|
| http://adlnet.gov/expapi/verbs/completed | completed | User finished the course |
| http://adlnet.gov/expapi/verbs/passed | passed | User passed with sufficient score |
| http://adlnet.gov/expapi/verbs/failed | failed | User did not meet passing score |
| http://adlnet.gov/expapi/verbs/answered | answered | User answered a question |
| http://adlnet.gov/expapi/verbs/commented | commented | User left a comment |
| http://adlnet.gov/expapi/verbs/viewed | viewed | User viewed content |
| http://adlnet.gov/expapi/verbs/attempted | attempted | User attempted an activity |

## Statement Structure (xAPI v1.0.3)

```json
{
    "actor": {
        "objectType": "Agent",
        "mbox": "mailto:user@example.com",
        "name": "User Name"
    },
    "verb": {
        "id": "http://adlnet.gov/expapi/verbs/completed",
        "display": {
            "en-US": "completed"
        }
    },
    "object": {
        "id": "http://example.com/activity/123",
        "objectType": "Activity",
        "definition": {
            "name": {
                "en-US": "Module Name"
            },
            "description": {
                "en-US": "Module Description"
            }
        }
    },
    "result": {
        "score": {
            "raw": 85,
            "min": 0,
            "max": 100,
            "scaled": 0.85
        },
        "success": true,
        "completion": true,
        "duration": "PT1H30M45S",
        "response": "answer123"
    },
    "context": {
        "registration": "reg-abc123",
        "language": "en-US"
    },
    "timestamp": "2026-04-21T10:45:00Z",
    "stored": "2026-04-21T10:45:01Z"
}
```

## JavaScript Integration (for scormdriver.js)

Add this to your SCORM xAPI package to communicate with PAÉLO:

```javascript
// PAÉLO xAPI Helper
const PAELOxAPI = {
    trackRecordId: null,
    actor: null,
    registration: null,
    baseUrl: window.location.origin,

    // Initialize xAPI session
    async initialize(trackRecordId) {
        this.trackRecordId = trackRecordId;
        
        try {
            const response = await fetch(`${this.baseUrl}/fr/track-record/xapi/initialize`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
                },
                body: JSON.stringify({
                    track_record_id: trackRecordId
                })
            });

            const data = await response.json();
            if (data.success) {
                this.actor = data.actor;
                this.registration = data.registration;
                return data;
            }
        } catch (error) {
            console.error('xAPI initialization error:', error);
        }
    },

    // Send a statement
    async sendStatement(statement) {
        if (!this.trackRecordId) {
            console.error('xAPI not initialized');
            return;
        }

        try {
            const response = await fetch(`${this.baseUrl}/fr/track-record/xapi/statement`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
                },
                body: JSON.stringify({
                    track_record_id: this.trackRecordId,
                    statement: statement
                })
            });

            const data = await response.json();
            return data.success;
        } catch (error) {
            console.error('Error sending xAPI statement:', error);
            return false;
        }
    },

    // Record completion
    async recordCompletion(score, maxScore = 100) {
        const statement = {
            actor: this.actor,
            verb: {
                id: 'http://adlnet.gov/expapi/verbs/completed',
                display: { 'en-US': 'completed' }
            },
            object: {
                id: window.location.href,
                objectType: 'Activity'
            },
            result: {
                score: {
                    raw: score,
                    max: maxScore,
                    scaled: score / maxScore
                },
                completion: true,
                success: score >= (maxScore * 0.7)
            },
            context: {
                registration: this.registration
            }
        };

        return this.sendStatement(statement);
    },

    // Create a generic statement
    createStatement(verb, object, result = null) {
        return {
            actor: this.actor,
            verb: verb,
            object: object,
            result: result,
            context: {
                registration: this.registration
            },
            timestamp: new Date().toISOString()
        };
    }
};
```

## Usage Example

```javascript
// In your SCORM content
const trackRecordId = new URLSearchParams(window.location.search).get('track_record_id');

// Initialize when the module loads
PAELOxAPI.initialize(trackRecordId);

// Send a statement when user completes a question
const questionStatement = PAELOxAPI.createStatement(
    {
        id: 'http://adlnet.gov/expapi/verbs/answered',
        display: { 'en-US': 'answered' }
    },
    {
        id: 'http://example.com/question/123',
        objectType: 'Activity'
    },
    {
        response: 'answer ABC',
        success: true
    }
);
PAELOxAPI.sendStatement(questionStatement);

// Record completion when module ends
window.addEventListener('beforeunload', async () => {
    const score = calculateFinalScore(); // Your implementation
    await PAELOxAPI.recordCompletion(score, 100);
});
```

## Data Synchronization

The system automatically synchronizes xAPI data to traditional SCORM format for backward compatibility:

- xAPI `result.score` → SCORM `cmi.score.raw`
- xAPI `result.success` → SCORM `cmi.success_status`
- xAPI `result.completion` → SCORM `cmi.completion_status`
- xAPI `result.duration` → SCORM `cmi.session_time`

## Running the Migration

After deploying the changes, run:

```bash
php artisan migrate
```

This will add the required xAPI columns to the `track_record` database table.

## Troubleshooting

### Statements not being saved
- Check that the track_record_id is correct
- Verify the database migration has been run
- Check Laravel logs in `storage/logs/`

### CSRF token errors
- Ensure `X-CSRF-TOKEN` header is included in requests
- The token can be found in `<meta name="csrf-token">` tag

### Statements not appearing in summary
- Verify the statement format matches xAPI v1.0.3 standard
- Check that `verb` and `result` fields are properly structured
- Look at the application logs for parsing errors

## Performance Notes

- Statements are stored in JSON format in a single `longText` column
- For high-volume tracking, consider implementing statement archiving
- Query `/xapi/summary/:id` instead of `/xapi/statements/:id` for large datasets

## References

- [xAPI Specification](https://github.com/adlnet/xAPI-Spec)
- [xAPI Verbs](http://xapi.vocab.pub/)
- [PAÉLO Documentation](../README.md)
