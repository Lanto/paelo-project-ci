
// LMSInitialize
function LMSInitialize(initializeInput) {
    displayLog("LMSInitialize: " + initializeInput);
    if (document.getElementById("submit_store")) document.getElementById("submit_store").disabled = true;
    if (version === 1) {
        API.cmi = data_scorm['cmi'];
        if ((this.cmi["cmi.core.lesson_status"] == "completed") || (this.cmi["cmi.core.lesson_status"] == "passed")) {
            if (document.getElementById("submit_store")) document.getElementById("submit_store").disabled = false;
        }
    }
    if (version === 2004) {
        API_1484_11.cmi = data_scorm['cmi'];
        API_1484_11.adl = data_scorm['adl'];
        if ((this.cmi["cmi.completion_status"] == "completed" || this.cmi["cmi.completion_status"] == "passed") || this.cmi["cmi.success_status"] == "passed") {
            if (document.getElementById("submit_store")) document.getElementById("submit_store").disabled = false;
        }
    }
    return "true";
}

// LMSGetValue
function LMSGetValue(varname) {
    if (this.cmi) {
        var varvalue = this.cmi[varname];
    } else {
        if (this.API) {
            var varvalue = this.API.cmi[varname];
        }
        if (this.API_1484_11) {
            var varvalue = this.API_1484_11.cmi[varname];
        }
    }
    displayLog("LMSGetValue: " + varname + "=" + varvalue);
    return varvalue;
}

// LMSSetValue
function LMSSetValue(varname, varvalue) {
    displayLog("LMSSetValue: " + varname + "=" + varvalue);

    this.cmi[varname] = varvalue;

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
        if (document.getElementById("submit_store")) document.getElementById("submit_store").disabled = false;
    }

    return varname;
}

// LMSCommit
function LMSCommit(commitInput) {
    displayLog("LMSCommit: " + commitInput);
    /*
    var data_body = this.cmi;
    store_scorm(data_body);
    */
    return true;
}

// LMSFinish
function LMSFinish(finishInput) {
    displayLog("LMSFinish: " + finishInput);
    // Finish();
    return true;
}

// LMSGetLastError
function LMSGetLastError() {
    displayLog("LMSGetLastError: ");
    return 0;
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
