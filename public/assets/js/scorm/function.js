
let _paeloScormInitialized = false;
let _paeloScormLastError = 0;

function _setLastError(code) {
    _paeloScormLastError = code;
}

function _getCmi() {
    if (version === 1) {
        if (window.API && window.API.cmi) return window.API.cmi;
    }
    if (version === 2004) {
        if (window.API_1484_11 && window.API_1484_11.cmi) return window.API_1484_11.cmi;
    }
    return this.cmi || {};
}

// Vérifie si le statut SCORM actuel indique une complétion
function _isScormCompleted(cmi) {
    if (version === 1) {
        const st = cmi["cmi.core.lesson_status"];
        return st === "completed" || st === "passed";
    }
    if (version === 2004) {
        const cs = cmi["cmi.completion_status"];
        const ss = cmi["cmi.success_status"];
        return cs === "completed" || cs === "passed" || ss === "passed";
    }
    return false;
}

// Active ou désactive les boutons/liens de soumission selon l'état de complétion
function _setSubmitEnabled(enabled) {
    const submit = document.getElementById("submit_store");
    const submitLink = document.getElementById("submit_store_link");

    if (submit) {
        submit.disabled = !enabled;
    }
    if (submitLink) {
        if (enabled) {
            submitLink.style.pointerEvents = '';
            submitLink.style.opacity = '';
            submitLink.removeAttribute('aria-disabled');
        } else {
            submitLink.style.pointerEvents = 'none';
            submitLink.style.opacity = '0.5';
            submitLink.setAttribute('aria-disabled', 'true');
        }
    }
}

// LMSInitialize
function LMSInitialize(initializeInput) {
    displayLog("LMSInitialize: " + initializeInput);

    _paeloScormInitialized = true;
    _setLastError(0);

    // Ensure CMIs exist so LMSGetValue never returns null/undefined for missing maps.
    if (version === 1) {
        if (window.API) {
            window.API.cmi = (data_scorm && data_scorm['cmi']) ? data_scorm['cmi'] : (window.API.cmi || {});
        }
    }
    if (version === 2004) {
        if (window.API_1484_11) {
            window.API_1484_11.cmi = (data_scorm && data_scorm['cmi']) ? data_scorm['cmi'] : (window.API_1484_11.cmi || {});
            window.API_1484_11.adl = (data_scorm && data_scorm['adl']) ? data_scorm['adl'] : (window.API_1484_11.adl || {});
        }
    }

    // Verrouiller le bouton soumettre jusqu'à la complétion du SCORM.
    // Si le SCORM était déjà complété (reprise de session), on le déverrouille immédiatement.
    const cmi = _getCmi();
    const alreadyCompleted = _isScormCompleted(cmi);
    _setSubmitEnabled(alreadyCompleted);

    return "true";
}

// LMSGetValue
function LMSGetValue(varname) {
    if (!_paeloScormInitialized) {
        _setLastError(101); // not initialized
        displayLog("LMSGetValue (not initialized): " + varname);
        return "";
    }

    _setLastError(0);
    const cmi = _getCmi();
    let varvalue = cmi ? cmi[varname] : "";

    // Many runtimes call `.toString()` on the return value; never return null/undefined.
    if (varvalue === undefined || varvalue === null) {
        varvalue = "";
    }

    displayLog("LMSGetValue: " + varname + "=" + varvalue);
    return String(varvalue);
}

// LMSSetValue
function LMSSetValue(varname, varvalue) {
    displayLog("LMSSetValue: " + varname + "=" + varvalue);

    if (!_paeloScormInitialized) {
        _setLastError(101);
        return "false";
    }

    _setLastError(0);
    const cmi = _getCmi();
    cmi[varname] = varvalue;

    var data_body = {};
    data_body[varname] = varvalue;
    store_scorm(data_body);

    var enable_submit = false;
    if (version === 1) {
        if (varname == "cmi.core.lesson_status" && (varvalue == "completed" || varvalue == "passed")) {
            enable_submit = true;
        }
    }
    if (version === 2004) {
        if (varname == "cmi.completion_status" && (varvalue == "completed" || varvalue == "passed")) {
            enable_submit = true;
        }
        if (varname == "cmi.success_status" && (varvalue == "passed")) {
            enable_submit = true;
        }
    }
    if (enable_submit) {
        _setSubmitEnabled(true);
    }

    // SCORM expects "true"/"false" string return values.
    return "true";
}

// LMSCommit
function LMSCommit(commitInput) {
    displayLog("LMSCommit: " + commitInput);
    /*
    var data_body = this.cmi;
    store_scorm(data_body);
    */
    _setLastError(0);
    return "true";
}

// LMSFinish
function LMSFinish(finishInput) {
    displayLog("LMSFinish: " + finishInput);
    // Finish();
    _setLastError(0);
    return "true";
}

// LMSGetLastError
function LMSGetLastError() {
    displayLog("LMSGetLastError: ");
    return _paeloScormLastError;
}

// LMSGetDiagnostic
function LMSGetDiagnostic(errorCode) {
    var errorValue = errorCode[errorCode];
    displayLog("LMSGetDiagnostic: " + errorValue);
    return errorValue;
}

// LMSGetErrorString
function LMSGetErrorString(errorCode) {
    var errorValue = errorCode[errorCode];
    displayLog("LMSGetErrorString: " + errorValue);
    return errorValue;
}

// displayLog
function displayLog(textToDisplay) {
    if (debug) {
        var loggerWindow = document.getElementById("logDisplay");
        var item = document.createElement("div");
        item.innerText = textToDisplay;
        loggerWindow.appendChild(item);
        console.log(textToDisplay);
    }
}

// openFullscreen
function openFullscreen() {
    let iframe = document.getElementById("extContent");

    if (iframe.requestFullscreen) {
        iframe.requestFullscreen();
    } else if (iframe.mozRequestFullScreen) { // Firefox
        iframe.mozRequestFullScreen();
    } else if (iframe.webkitRequestFullscreen) { // Chrome, Safari, Opera
        iframe.webkitRequestFullscreen();
    } else if (iframe.msRequestFullscreen) { // IE/Edge
        iframe.msRequestFullscreen();
    }
}

// store_scorm
function store_scorm(data_post) {
    let commit_value = "cmi.*";
    let count = Object.keys(data_post).length;
    if (count == 1) {
        let first_value = Object.keys(data_post)[0];
        commit_value = first_value;
    }

    data_post["_token"] = _token;
    data_post["_id"] = _id;

    fetch(_url, {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify(data_post)
    })
        .then(response => response.json())
        .then(result => debug ? console.log("Saved : ", result) : false)
        .catch(error => debug ? console.error("Error : ", error) : false);

    if (version === 1) {
        this.API.LMSCommit(commit_value);
    }
    if (version === 2004) {
        this.API_1484_11.Commit(commit_value);
    }
}

// Finish
function Finish() {
    var data_body = {};
    if (version === 1) {
        var key_session_time = "cmi.core.session_time";
        var key_total_time = "cmi.core.total_time";
    }
    if (version === 2004) {
        var key_session_time = "cmi.session_time";
        var key_total_time = "cmi.total_time";
    }
    let session_time = LMSGetValue(key_session_time);
    session_time = ScormTimeToSeconds(session_time);
    let total_time = LMSGetValue(key_total_time);
    if (version === 1) {
        total_time = ScormTimeToSeconds(total_time);
    }
    if (version === 2004) {
        total_time = ScormTimeToSeconds(ScormTimeToTime(total_time));
    }
    total_time = total_time + session_time;
    total_time = SecondsToScormTime(total_time);

    if (version === 1) {
        // this.API.LMSCommit(commit_value);
    }
    if (version === 2004) {
        // this.API_1484_11.Commit(commit_value);
    }

    data_body[key_total_time] = total_time;
    store_scorm(data_body);
}

// Format as HH:MM:SS
function ScormTimeToTime(scormTime) {
    const match = scormTime.match(/PT(\d+H)?(\d+M)?(\d+S)?/);

    let hours = match[1] ? parseInt(match[1]) : 0;
    let minutes = match[2] ? parseInt(match[2]) : 0;
    let seconds = match[3] ? parseInt(match[3]) : 0;

    return [hours, minutes, seconds].map(n => String(n).padStart(2, '0')).join(":");
}

// ScormTimeToSeconds
function ScormTimeToSeconds(scormTime) {
    if (isValidScormTime(scormTime)) {
        var parts = scormTime.split(":");
        var hours = parseInt(parts[0], 10);
        var minutes = parseInt(parts[1], 10);
        var seconds = parseInt(parts[2], 10);
        return (hours * 3600) + (minutes * 60) + seconds;
    }
    return 0;
}

// SecondsToScormTime
function SecondsToScormTime(seconds) {
    var hours = String(Math.floor(seconds / 3600)).padStart(4, '0');
    var minutes = String(Math.floor((seconds % 3600) / 60)).padStart(2, '0');
    var secs = String(seconds % 60).padStart(2, '0');
    return hours + ":" + minutes + ":" + secs;
}

// saveScormData
function saveScormData(information) {
    if (debug) {
        console.log("Saving SCORM data..." + information);
    }

    /*
    if (version === 1) {
        this.API.LMSCommit("");
        this.API.LMSFinish("");
    }

    if (version === 2004) {
        this.API_1484_11.Commit("");
        this.API_1484_11.Terminate("");
    }
    */
    // Finish();
    if (version === 1) {
        var key_session_time = "cmi.core.session_time";
        var key_total_time = "cmi.core.total_time";
    }
    if (version === 2004) {
        var key_session_time = "cmi.session_time";
        var key_total_time = "cmi.total_time";
    }
    var data_body = {};
    data_body[key_total_time] = 0;
    store_scorm(data_body);
}

// isValidScormTime
function isValidScormTime(scormTime) {
    return /^\d{4}:\d{2}:\d{2}$/.test(scormTime);
}
