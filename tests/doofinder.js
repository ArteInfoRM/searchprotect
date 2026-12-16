/**
 * @copyright 2026 Tecnoacquisti.com
 * @license MIT
 */
const assert = require('node:assert/strict');
const path = require('node:path');
const {chromium} = require('playwright');

(async () => {
  const browser = await chromium.launch();
  try {
    for (const skipIqit of [false, true]) {
      const page = await browser.newPage();
      const errors = [];
      page.on('pageerror', (error) => errors.push(error.message));
      await page.route('**/*', (route) => route.fulfill({
        contentType: 'text/html',
        body: '<form id="search_widget" action="/it/module/iqitsearch/searchiqit"><input name="s"></form>',
      }));
      await page.goto('https://shop.example/it/ricerca?s=NI%C3%91OS');
      await page.evaluate((skip) => {
        window.searchProtectDoofinder = {skipIqit: skip, openKeyword: true, maxLength: 100};
        window.jQuery = {ajaxPrefilter: (filter) => { window.filter = filter; }};
      }, skipIqit);
      await page.addScriptTag({path: path.join(__dirname, '../views/js/doofinder.js')});
      const result = await page.evaluate(() => {
        const input = document.querySelector('input');
        const submit = () => input.form.dispatchEvent(new Event('submit', {bubbles: true, cancelable: true}));
        const emit = (name, query) => document.dispatchEvent(new CustomEvent(name, {detail: {query}}));
        const ajax = (url, s) => {
          let aborted = false;
          if (window.filter) {
            window.filter({type: 'POST', url}, {data: {s, resultsPerPage: 10, ajax: true}},
              {abort: () => { aborted = true; }});
          }
          return aborted;
        };
        const before = submit();
        emit('doofinder.ready');
        const term = input.value;
        emit('doofinder.show');
        emit('doofinder.layer.search', 'Other');
        const unrelated = submit();
        emit('doofinder.layer.search', term);
        const active = submit();
        const blocked = ajax(input.form.action, term);
        const other = ajax('/module/doofinder/feed', term) || ajax(input.form.action, 'Other')
          || ajax('https://external.example/it/module/iqitsearch/searchiqit', term);
        emit('doofinder.hide');
        return [before, term, unrelated, active, blocked, other, submit(), ajax(input.form.action, term)];
      });
      assert.deepEqual(result, [true, 'NIÑOS', true, false, skipIqit, false, true, false]);
      assert.deepEqual(errors, []);
      await page.close();
    }
    console.log('Doofinder browser checks passed.');
  } finally {
    await browser.close();
  }
})();
