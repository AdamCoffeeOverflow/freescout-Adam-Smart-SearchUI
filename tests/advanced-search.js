const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const js = fs.readFileSync('Public/js/module.js', 'utf8');
const php = fs.readFileSync('Http/Controllers/SmartSearchController.php', 'utf8');
const view = fs.readFileSync('Resources/views/search.blade.php', 'utf8');
const begin = js.indexOf('      function advancedSearchUrl(');
const end = js.indexOf('      var nativeSearchForm',begin);
assert.ok(begin >= 0 && end > begin);
function element(tag) {
  return {tag,children:[],attributes:{},appendChild(node){this.children.push(node);},
    setAttribute(k,v){this.attributes[k]=v;},querySelector(){return null;}};
}
const context = {smartUrl:'/helpdesk/smart-search',document:{createElement:element},
  I18N:{advanced:'Advanced',advancedSearch:'Advanced Search'},clearNode(el){el.children=[];}};
vm.createContext(context);
vm.runInContext(js.slice(begin,end),context);
assert.equal(context.advancedSearchUrl(''),'/helpdesk/smart-search?advanced=1');
assert.equal(context.advancedSearchUrl('  #1234  '),'/helpdesk/smart-search?advanced=1&q=%231234');
assert.equal(context.advancedSearchUrl('a+b & café'),'/helpdesk/smart-search?advanced=1&q=a%2Bb%20%26%20caf%C3%A9');
context.smartUrl='/helpdesk/smart-search?existing=1';
assert.equal(context.advancedSearchUrl('x'),'/helpdesk/smart-search?existing=1&advanced=1&q=x');
const group=element('span');
const form={querySelector(sel){return sel==='.input-group-btn'?group:group.children.find(n=>n.className.includes('adamsmartsearchui-more'))||null;}};
context.addAdvancedButton(form); context.addAdvancedButton(form);
assert.equal(group.children.length,1);
assert.equal(group.children[0].type,'button');
assert.equal(group.children[0].attributes['aria-label'],'Advanced Search');
assert.equal(group.children[0].children[1].textContent,'Advanced');
for(const name of ['renderDd','renderHistoryList','renderHistoryLoading']) {
  const from=js.indexOf('function '+name+'(');
  const next=js.indexOf('\n              function ',from+1);
  assert.ok(js.slice(from,next).includes('appendAdvancedShortcut(frag)'),name+' includes shortcut');
}
assert.ok(php.includes("if ((string)$request->get('advanced', '') !== '1' && $schemaOk"));
assert.ok(view.includes('name="advanced" value="1"'));
console.log('Advanced Search regression checks passed.');
