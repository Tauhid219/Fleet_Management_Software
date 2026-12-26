import React from 'react';

const EMPTY_LINE = { part_id: '', qty: '' };

/** The parts used in a maintenance, one line per part. */
export default function PartLines({ lines, onChange, parts }) {
    const shown = lines.length > 0 ? lines : [EMPTY_LINE];
    const setLine = (index, change) => onChange(shown.map((line, i) => (i === index ? { ...line, ...change } : line)));

    return shown.map((line, i) => (
        <div className='row mb-4' key={i}>
            <div className='form-group col-md-5'>
                <label>Parts Name</label>
                <select className='form-control' value={line.part_id} onChange={(e) => setLine(i, { part_id: e.target.value })}>
                    <option value=''>Select Parts</option>
                    {parts.map((part) => <option value={part.id} key={part.id}>{part.name}</option>)}
                </select>
            </div>
            <div className='form-group col-md-5'>
                <label>Quantity</label>
                <input type='text' className='form-control' value={line.qty} onChange={(e) => setLine(i, { qty: e.target.value })} />
            </div>
            <div className='form-group col-md-2 mt-4'>
                {shown.length !== 1 &&
                    <button className='btn btn-sm btn-secondary mx-1' onClick={() => onChange(shown.filter((_, index) => index !== i))}><h5>-</h5></button>}
                {shown.length - 1 === i &&
                    <button className='btn btn-sm btn-success mx-1' onClick={() => onChange([...shown, EMPTY_LINE])}><h5>+</h5></button>}
            </div>
        </div>
    ));
}

/** Leaves out the lines that were not filled in. */
export function withoutEmptyLines(values) {
    return { ...values, parts: values.parts.filter((line) => line.part_id !== '' || line.qty !== '').map(({ part_id, qty }) => ({ part_id, qty })) };
}
