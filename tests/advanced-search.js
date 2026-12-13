const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const js = fs.readFileSync('Public/js/module.js', 'utf8');
const php = fs.readFileSync('Http/Controllers/SmartSearchController.php', 'utf8');
const view = fs.readFileSync('Resources/views/search.blade.php', 'utf8');
const begin = js.indexOf('      function advancedSearchUrl(');
const end = js.indexOf('      var nativeSearchForm',begin);
assert.ok(begin >= 0 && end > begin);
const context = {smartUrl:'/helpdesk/smart-search'};
vm.createContext(context);
vm.runInContext(js.slice(begin,end),context);
assert.equal(context.advancedSearchUrl(''),'/helpdesk/smart-search?advanced=1');
assert.equal(context.advancedSearchUrl('  #1234  '),'/helpdesk/smart-search?advanced=1&q=%231234');
assert.equal(context.advancedSearchUrl('a+b & café'),'/helpdesk/smart-search?advanced=1&q=a%2Bb%20%26%20caf%C3%A9');
context.smartUrl='/helpdesk/smart-search?existing=1';
assert.equal(context.advancedSearchUrl('x'),'/helpdesk/smart-search?existing=1&advanced=1&q=x');
assert.ok(!js.includes('addAdvancedButton('), 'native search forms retain their original controls');
assert.ok(!js.includes('adamsmartsearchui-advanced-label'), 'no extra navbar label');
assert.ok(!fs.readFileSync('Public/css/module.css','utf8').includes('adamsmartsearchui-advanced-label'), 'no extra navbar styling');
for(const name of ['renderDd','renderHistoryList','renderHistoryLoading']) {
  const from=js.indexOf('function '+name+'(');
  const next=js.indexOf('\n              function ',from+1);
  assert.ok(js.slice(from,next).includes('appendAdvancedShortcut(frag)'),name+' includes shortcut');
}
assert.ok(php.includes("if ((string)$request->get('advanced', '') !== '1' && $schemaOk"));
assert.ok(view.includes('name="advanced" value="1"'));
console.log('Advanced Search regression checks passed.');
