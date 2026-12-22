/**
 * Global DataTables AJAX prefilter (WAF-safe transport).
 *
 * Converts DataTables server-side requests into a single POST parameter (`dt_payload`)
 * containing base64-encoded JSON so long `columns[...][...]` query strings never trigger
 * strict WAF rules (e.g. F5 BIG-IP ASM, ModSecurity) or PHP `max_input_vars`.
 */
(function (window) {
    'use strict';

    var $ = window.jQuery || window.$;
    if (!$ || typeof $.ajaxPrefilter !== 'function') {
        return;
    }

    function isDataTableQuery(qs) {
        if (!qs || typeof qs !== 'string') {
            return false;
        }
        return /(?:^|&)draw=/.test(qs) && /(?:^|&)columns(?:\[|%5B)0(?:\]|%5D)/.test(qs);
    }

    function setNestedValue(target, rawKey, value) {
        var keys = [];
        var bracketPos = rawKey.indexOf('[');
        if (bracketPos === -1) {
            target[rawKey] = value;
            return;
        }

        keys.push(rawKey.slice(0, bracketPos));
        var rest = rawKey.slice(bracketPos);
        var re = /\[([^\]]*)\]/g;
        var match;
        while ((match = re.exec(rest)) !== null) {
            keys.push(match[1]);
        }

        var current = target;
        for (var i = 0; i < keys.length - 1; i++) {
            var k = keys[i];
            if (k === '') {
                k = '0';
            }
            if (typeof current[k] !== 'object' || current[k] === null) {
                current[k] = {};
            }
            current = current[k];
        }

        var lastKey = keys[keys.length - 1];
        if (lastKey === '') {
            if (!Array.isArray(current)) {
                current[0] = value;
            } else {
                current.push(value);
            }
        } else {
            current[lastKey] = value;
        }
    }

    function parseQueryToObject(qs) {
        var obj = {};
        if (!qs) {
            return obj;
        }

        if (typeof window.URLSearchParams === 'function') {
            var params = new window.URLSearchParams(qs);
            params.forEach(function (val, key) {
                setNestedValue(obj, key, val);
            });
            return obj;
        }

        var pairs = qs.split('&');
        for (var i = 0; i < pairs.length; i++) {
            if (!pairs[i]) {
                continue;
            }
            var idx = pairs[i].indexOf('=');
            var rawK = idx === -1 ? pairs[i] : pairs[i].slice(0, idx);
            var rawV = idx === -1 ? '' : pairs[i].slice(idx + 1);
            var key = decodeURIComponent(rawK.replace(/\+/g, ' '));
            var val = decodeURIComponent(rawV.replace(/\+/g, ' '));
            setNestedValue(obj, key, val);
        }
        return obj;
    }

    function utf8ToBase64(str) {
        if (typeof window.TextEncoder === 'function') {
            var bytes = new window.TextEncoder().encode(str);
            var bin = '';
            for (var i = 0; i < bytes.length; i++) {
                bin += String.fromCharCode(bytes[i]);
            }
            return window.btoa(bin);
        }
        return window.btoa(window.unescape(encodeURIComponent(str)));
    }

    $.ajaxPrefilter(function (options) {
        var method = (options.type || options.method || 'GET').toUpperCase();
        var url = options.url || '';
        var qIndex = url.indexOf('?');
        var urlQuery = qIndex !== -1 ? url.slice(qIndex + 1) : '';
        var bodyQuery = typeof options.data === 'string' ? options.data : '';

        var payloadObj = null;
        if (options.data && typeof options.data === 'object' && typeof options.data.draw !== 'undefined' && options.data.columns) {
            payloadObj = urlQuery ? parseQueryToObject(urlQuery) : {};
            for (var key in options.data) {
                if (Object.prototype.hasOwnProperty.call(options.data, key)) {
                    payloadObj[key] = options.data[key];
                }
            }
            if (qIndex !== -1) {
                options.url = url.slice(0, qIndex);
            }
        } else if (isDataTableQuery(bodyQuery)) {
            var combined = urlQuery ? (urlQuery + '&' + bodyQuery) : bodyQuery;
            payloadObj = parseQueryToObject(combined);
            if (qIndex !== -1) {
                options.url = url.slice(0, qIndex);
            }
        } else if (method === 'GET' && isDataTableQuery(urlQuery)) {
            payloadObj = parseQueryToObject(urlQuery);
            options.url = url.slice(0, qIndex);
        } else {
            return;
        }

        var encoded = utf8ToBase64(JSON.stringify(payloadObj));

        options.type = 'POST';
        options.method = 'POST';
        options.hasContent = true;
        options.contentType = 'application/x-www-form-urlencoded; charset=UTF-8';
        options.processData = false;
        options.data = 'dt_payload=' + encodeURIComponent(encoded);
    });
})(window);
