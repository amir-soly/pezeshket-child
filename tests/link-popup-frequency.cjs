const fs = require('fs');
const vm = require('vm');
const assert = require('assert');
const source = fs.readFileSync(require('path').join(__dirname, '../assets/js/link-popup.js'), 'utf8');
let cookie = '';
let expires = 0;
let opened = 0;
function loadPage(opener) {
    const document = {
        get cookie() { return cookie; },
        set cookie(value) {
            cookie = value.split(';')[0];
            expires = Date.parse((value.match(/expires=([^;]+)/) || [])[1]);
        },
    };
    const window = { pezeshketPopupUrl: 'https://example.com/', location: { href: 'https://pezeshket.com/' }, focus() {} };
    const context = { window, document, screen: { width: 1440, height: 900 }, open() { opened++; return opener; }, initAdLayer() {}, XBrowserAddHandlerPops() {} };
    vm.runInNewContext(source, context);
    return document;
}
let page = loadPage(null);
page.onclick();
assert.equal(opened, 1);
assert(expires - Date.now() > 23 * 60 * 60 * 1000, 'cookie must last 24 hours');
page.onclick();
assert.equal(opened, 1, 'same page opened twice');
page = loadPage({});
assert.equal(page.onclick, undefined, 'new page rearmed within 24 hours');
assert.equal(opened, 1);
console.log('PASS: one popup attempt per browser in 24 hours, including blocked attempts.');
