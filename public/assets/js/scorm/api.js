
if (version === 1) {
    function API() { };

    API.LMSInitialize = LMSInitialize;
    API.LMSFinish = LMSFinish;
    API.LMSGetValue = LMSGetValue;
    API.LMSSetValue = LMSSetValue;
    API.LMSCommit = LMSCommit;
    API.LMSGetLastError = LMSGetLastError;
    API.LMSGetErrorString = LMSGetErrorString;
    API.LMSGetDiagnostic = LMSGetDiagnostic;

    API.cmi = data_scorm['cmi'];

    window.API = API;
}

if (version === 2004) {
    function API_1484_11() { };

    API_1484_11.Initialize = LMSInitialize;
    API_1484_11.Terminate = LMSFinish;
    API_1484_11.GetValue = LMSGetValue;
    API_1484_11.SetValue = LMSSetValue;
    API_1484_11.Commit = LMSCommit;
    API_1484_11.GetLastError = LMSGetLastError;
    API_1484_11.GetErrorString = LMSGetErrorString;
    API_1484_11.GetDiagnostic = LMSGetDiagnostic;

    API_1484_11.cmi = data_scorm['cmi'];
    API_1484_11.adl = data_scorm['adl'];

    window.API_1484_11 = API_1484_11;
}

let errorCodes = {
    0: "No error (Aucune erreur)",
    101: "LMS not initialized (API SCORM non initialisée)",
    201: "Invalid argument error (Argument invalide dans LMSSetValue)",
    202: "Element cannot have children (Élément ne peut pas contenir d'autres éléments)",
    203: "Element not an array – cannot have count (Élément non iterable)",
    301: "Not implemented error (Non implémenté dans le LMS)",
    401: "Data model element value not initialized (Valeur non initialisée)",
    402: "Data model element is read-only (Élément en lecture seule)",
    403: "Data model element is write-only (Élément en écriture seule)",
    404: "Data model element type mismatch (Type incorrect)",
}


window.addEventListener("beforeunload", function (event) {
    saveScormData("beforeunload");
});

