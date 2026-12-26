import React from 'react';
import { useForm, useOptions } from '../hooks';

/** Adds a payment for a maintenance, or changes the one with the given id. The vendor follows from the maintenance. */
export default function VendorPaymentForm({ id, notify, onSaved }) {
    const maintenances = useOptions('/maintenances', notify);
    const form = useForm('/vendor-payments', { maintenance_id: '', paid_amount: '', payment_date: '' }, { id, notify, onSaved });
    const payable = maintenances.filter((m) => Number(m.due) > 0 || m.id === form.record?.maintenance_id);

    return (
        <table className='table table-bordered'>
            <tbody>
                <tr>
                    <th>Maintenance</th>
                    <td>
                        <select className='form-control' {...form.field('maintenance_id')}>
                            <option value=''>Select Maintenance</option>
                            {payable.map((m) =>
                                <option value={m.id} key={m.id}>{m.start_date} - {m.vehicle_name} - {m.details} - {m.vendor_name} (due {m.due})</option>
                            )}
                        </select>
                    </td>
                </tr>
                <tr>
                    <th>Amount</th>
                    <td><input type='text' className='form-control' {...form.field('paid_amount')} /></td>
                </tr>
                <tr>
                    <th>Payment Date</th>
                    <td><input type='date' className='form-control' {...form.field('payment_date')} /></td>
                </tr>
                <tr>
                    <td colSpan={2}><input type='submit' className='btn btn-block btn-primary' value="Save" onClick={form.save} /></td>
                </tr>
            </tbody>
        </table>
    );
}
