import test from 'node:test'
import assert from 'node:assert/strict'
import {parseInvoice, invoiceLines} from '../../public/js/vehicle-invoice.js'

const plates = [{text:'AA-11-BB', value:'1'}, {text:'22-CC-33', value:'2'}]
const invoice = ['Viatura AA 11 BB', 'Equilibragem', 'Data emissão Data vencimento',
    '2026-10-12 2026-11-12', 'IVA Normal 23% 32,52 7,48', 'Líquido 32,52',
    'Imposto 7,48', 'Total (Euro) € 40,00']

test('duplicate copies, issue date, existing plate and stored tyre key', () => {
    assert.deepEqual(parseInvoice([...invoice,...invoice], plates), {
        vehicle_item_id:'1', expense_type:'Penus', date:'2026-10-12',
        value:'32.52', vat:'23.00', final_value:'40.00'
    })
})
test('unrecognised or ambiguous data stays manual', () => {
    const data = parseInvoice([...invoice,'22CC33','Seguro automóvel','Total 400,00','Data: 02/12/2026'], plates)
    for (const key of ['date','vehicle_item_id','expense_type','final_value']) assert.equal(data[key],undefined)
    assert.equal(parseInvoice([],plates).value,undefined)
    assert.equal(parseInvoice(['Data: 31/02/2026'],plates).date,undefined)
    assert.equal(parseInvoice([...invoice,'IVA 6%'],plates).vat,undefined)
})
test('Portuguese totals, fuel and dates', () => {
    const data = parseInvoice(['Gasóleo', 'Data: 03/01/2026', 'Base tributável 1.000,00 €','Total a pagar 1.230,00 €'],plates)
    assert.equal(data.expense_type,'Combustível')
    assert.equal(data.value,'1000.00')
    assert.equal(data.vat,'23.00')
    assert.equal(data.date,'2026-01-03')
})
test('reconstruct visual order', () => {
    const cell = (str,x,y) => ({str,transform:[1,0,0,1,x,y]})
    assert.deepEqual(invoiceLines([cell('40,00',80,30),cell('TOTAL',20,29),cell('Pneus',20,60)]),['Pneus','TOTAL 40,00'])
})

test('company expense ignores the vehicle even when printed on the invoice', () => {
    assert.deepEqual(parseInvoice(invoice), {
        expense_type:'Penus', date:'2026-10-12', value:'32.52', vat:'23.00', final_value:'40.00'
    })
})

test('company categories without a plate and ambiguous invoices', () => {
    const lines = ['Serviços de limpeza', 'Data da fatura: 02/12/2026', 'Base tributável 100,00', 'Total 123,00']
    assert.deepEqual(parseInvoice(lines), {
        expense_type:'Limpeza', date:'2026-12-02', value:'100.00', vat:'23.00', final_value:'123.00'
    })
    assert.equal(parseInvoice([...lines, 'Facebook Ads']).expense_type, undefined)
    assert.equal(parseInvoice(['GestTVDE']).expense_type, 'GestTVDE')
    assert.equal(parseInvoice(['GestTVDE'], plates).expense_type, undefined)
})
