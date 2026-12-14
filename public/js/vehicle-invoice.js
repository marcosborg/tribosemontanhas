// PDF.js 5.4.624, legacy build (pdfjs-dist). Keep the worker on the same origin.
export async function readInvoice(file, plates) {
    const pdf = await import('./pdfjs/pdf.min.js')
    pdf.GlobalWorkerOptions.workerSrc = new URL('./pdfjs/pdf.worker.min.js', import.meta.url).href
    const task = pdf.getDocument({data: await file.arrayBuffer(), isEvalSupported: false, useWorkerFetch: false})
    try {
        const doc = await task.promise
        if (doc.numPages > 20) throw new Error('Documento demasiado longo')
        const lines = []
        for (let i = 1; i <= doc.numPages; i++) {
            const page = await doc.getPage(i)
            const {items} = await page.getTextContent()
            lines.push(...invoiceLines(items))
            page.cleanup()
        }
        return parseInvoice(lines, plates)
    } finally {
        await task.destroy()
    }
}

// Accounting software often writes the values before their column headings.
export function invoiceLines(items) {
    const rows = []
    for (const item of items.filter(i => i.str?.trim()).sort((a,b) => b.transform[5] - a.transform[5])) {
        const y = item.transform[5]
        if (!rows.length || rows.at(-1).y - y > 2.5) rows.push({y, cells: []})
        rows.at(-1).cells.push(item)
    }
    return rows.map(row => row.cells.sort((a,b) => a.transform[4] - b.transform[4]).map(i => i.str.trim()).join(' '))
}

function unique(values) {
    const distinct = new Set(values)
    return distinct.size === 1 ? [...distinct][0] : undefined
}

function invoiceDate(lines) {
    const dates = line => Array.from(line.matchAll(/\b(\d{4}|\d{2})[-/.](\d{2})[-/.](\d{4}|\d{2})\b/g), ([,a,m,b]) =>
        a.length === 4 ? [a,m,b].join('-') : [b,m,a].join('-'))
    const labelled = []
    for (const [i,line] of lines.entries()) {
        const label = /\bdata(?: de| da)? (?:emissao|fatura|documento)|^data\s*:/i.exec(line)
        if (!label) continue
        const after = line.slice(label.index + label[0].length)
        const date = dates(after)[0] || dates(lines[i+1] || '')[0]
        if (date) labelled.push(date)
    }
    const date = unique(labelled.length ? labelled : lines.flatMap(dates))
    if (date && Number.isFinite(Date.parse(date)) && new Date(date).toISOString().startsWith(date)) return date
}

const rubrics = [
    [/\b(pneus?|equilibragem|alinhamento de direcao)\b/, 'Penus'], // stored key for Pneus
    [/\b(gasoleo|gasolina|combustivel|diesel)\b/, 'Combustível'],
    [/\b(portagens?|via verde)\b/, 'Portagens'],
    [/\binspecao\b/, 'Inspeção'],
    [/\b(iuc|imposto unico de circulacao)\b/, 'IUC'],
    [/\b(lavagem|limpeza auto)\b/, 'Limpeza Auto'],
    [/\b(mecanica|revisao|mudanca de oleo|pastilhas de travao)\b/, 'Mecánica'],
    [/\b(bate[- ]chapa|chaparia)\b/, 'Bate-chapa'],
    [/\bseguro automovel\b/, 'Seguro'],
    [/\bcartrack\b/, 'Cartrack']
]

function amounts(lines) {
    const bases = [], totals = [], rates = [], taxes = []
    const money = /(?:\d{1,3}(?:[. ]\d{3})+|\d+)[,.]\d{2}(?!\d|\s*%)/
    const cents = str => Number(str.replace(/\D/g,''))
    for (const line of lines) {
        const amountAfter = (label, list) => {
            const tail = line.match(label)?.[1]
            const number = tail?.match(money)
            if (number && /^(?:[\s:€()]|eur(?:os?)?)*$/.test(tail.slice(0,number.index))) list.push(cents(number[0]))
        }
        amountAfter(/\b(?:liquido|base tributavel|total sem iva|total s\/\s*iva|incidencia|total iliquido)\b(.*)/, bases)
        amountAfter(/\btotal\b(?:\s+(?:a pagar|com iva|c\/iva|documento|da fatura|final|geral))?\s*((?:[\s():€]|eur(?:os?)?)*[\d., ]+)(?:€|eur(?:os?)?)?$/, totals)
        amountAfter(/\b(?:imposto|total iva|valor iva)\b(.*)/, taxes)
        const rate = line.match(/\b(?:iva(?: normal)?|taxa)\s*[:(]?\s*(\d{1,2}(?:[.,]\d+)?)\s*%/)
        if (rate) rates.push(Number(rate[1].replace(',','.')))
    }
    const total = unique(totals), tax = unique(taxes)
    const base = unique(bases) ?? (total != null && tax != null ? total-tax : undefined)
    if (!(base > 0 && total >= base) || rates.some(r => r !== rates[0])) return {}
    const vat = unique(rates) ?? unique([0,4,5,6,9,12,13,16,22,23].filter(r => Math.round(base*r/100) === total-base))
    if (vat == null || Math.abs(base + Math.round(base*vat/100) - total) > 1 ||
        (tax != null && Math.abs(base+tax-total) > 1)) return {}
    return {value:(base/100).toFixed(2), vat:vat.toFixed(2), final_value:(total/100).toFixed(2)}
}

const companyRubrics = [
    ...rubrics,
    [/\b(advogados?|servicos juridicos|honorarios de advocacia)\b/, 'Advogados'],
    [/\b(facebook ads|meta ads|meta platforms ireland)\b/, 'Facebook ADS'],
    [/\bgest\s?tvde\b/, 'GestTVDE'],
    [/\bseguro de vida\b/, 'Seguro Vida Banco'],
    [/\b(servicos de limpeza|limpeza de escritorios)\b/, 'Limpeza'],
    [/\b(subscricao tesla|tesla premium connectivity)\b/, 'Subscrição Tesla']
]

export function parseInvoice(raw, plates = null) {
    const lines = raw.map(s => s.normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase().replace(/\s+/g,' ').trim())
    const text = lines.join('\n')
    const matches = (plates ?? []).filter(({value,text:label}) => {
        const id = label.toLowerCase().replace(/[^a-z0-9]/g,'')
        return value && id.length === 6 && new RegExp('\\b'+id.match(/../g).join('[ .–-]*')+'\\b').test(text)
    })
    return {
        ...(plates && {vehicle_item_id:unique(matches.map(option => option.value))}),
        expense_type:unique((plates ? rubrics : companyRubrics).filter(([pattern]) => pattern.test(text)).map(([,key]) => key)),
        date:invoiceDate(lines),
        ...amounts(lines)
    }
}

export function bindInvoice(zone) {
    bindForm(zone.element.closest('form'), zone)
}

export function bindCompanyInvoice(input) {
    const {read, remove} = bindForm(input.form)
    const clear = document.getElementById('clear-documents')
    let pdf
    input.addEventListener('change', () => {
        if (pdf) remove(pdf)
        clear.hidden = !input.files.length
        document.getElementById('document-names').textContent = [...input.files].map(file => file.name).join(', ')
        pdf = [...input.files].find(isPdf)
        const oversized = [...input.files].some(file => file.size > 10 * 1024 * 1024)
        input.setCustomValidity(oversized ? 'Máximo de 10 MB por ficheiro.' : '')
        if (oversized) input.reportValidity()
        else if (pdf) read(pdf)
    })
    clear.addEventListener('click', () => {
        input.value = ''
        input.dispatchEvent(new Event('change'))
    })
}

function isPdf(file) {
    return /\.pdf$/i.test(file.name) || file.type === 'application/pdf'
}

function bindForm(form, zone = null) {
    const fields = form.elements
    const status = document.getElementById('invoice-status')
    const totals = ['value','vat','final_value']
    const labels = {expense_type:'rubrica', date:'data', value:'valores'}
    if (zone) labels.vehicle_item_id = 'matrícula'
    const dirty = new Set()
    let current, reading = false, originals = {}
    function protect(event) {
        const name = event.target.name
        dirty.add(totals.includes(name) ? 'value' : name)
    }
    $(form).on('input change dp.change', protect)
    function set(name, value) {
        if (name === 'expense_type' && !value) {
            for (const radio of fields[name]) radio.checked = false
            return
        }
        fields[name].value = value
        if (name === 'vehicle_item_id') $(fields[name]).trigger('change.select2')
        if (name === 'date') $(fields.date).data('DateTimePicker')?.date(value || null)
        if (name === 'final_value') fields[name].dispatchEvent(new Event('input'))
    }
    function apply(values) {
        $(form).off('input change dp.change', protect)
        try {
            for (const [name,value] of Object.entries(values)) {
                if (!dirty.has(totals.includes(name) ? 'value' : name)) set(name,value)
            }
        } finally {
            $(form).on('input change dp.change', protect)
        }
    }
    function busy() {
        form.querySelector('[type=submit]').disabled = reading || zone?.getUploadingFiles().length > 0 || zone?.getQueuedFiles().length > 0
    }
    function remove(file) {
        if (file !== current) return
        current = null
        reading = false
        apply(originals)
        originals = {}
        status.textContent = 'PDF removido. Verifique os campos antes de guardar.'
        busy()
    }
    async function read(file) {
        if (!isPdf(file)) return
        if (current || form.querySelector('#is_group_expense')?.checked) {
            status.textContent = 'PDF anexado. A leitura automática aplica-se apenas ao primeiro PDF de uma despesa individual.'
            return
        }
        current = file
        reading = true
        busy()
        status.textContent = 'A ler a fatura…'
        try {
            const result = await readInvoice(file, zone ? [...fields.vehicle_item_id.options] : null)
            if (file !== current) return
            if (form.querySelector('#is_group_expense')?.checked) {
                status.textContent = 'Despesa em grupo. Preencha os valores por viatura.'
                return
            }
            const values = {}, missing = []
            for (const [name,label] of Object.entries(labels)) {
                if (dirty.has(name) || !result[name]) {
                    missing.push(label)
                    continue
                }
                for (const key of name === 'value' ? totals : [name]) {
                    originals[key] = fields[key].value
                    values[key] = result[key]
                }
            }
            apply(values)
            status.textContent = missing.length ? 'Confirme ou preencha manualmente: ' + missing.join(', ') + '.' :
                (zone ? 'Matrícula, rubrica' : 'Rubrica') + ', data e valores preenchidos. Pode editar tudo antes de guardar.'
        } catch {
            if (file === current) status.textContent = 'Não foi possível ler o PDF. Preencha os campos manualmente.'
        } finally {
            if (file === current) reading = false
            busy()
        }
    }
    if (zone) {
        zone.on('sending', busy)
        zone.on('complete', busy)
        zone.on('error', () => { status.textContent = 'Falha no envio. Verifique o ficheiro antes de guardar.' })
        zone.on('removedfile', remove)
        zone.on('success', read)
    }
    return {read, remove}
}
