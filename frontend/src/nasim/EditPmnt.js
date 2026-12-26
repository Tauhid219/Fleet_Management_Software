import React, { useState } from 'react';
import { useParams } from 'react-router-dom';
import Menu from '../Menu';
import Footer from '../Footer';
import { useForm, useOptions, useRedirect } from '../hooks';

export default function EditPmnt() {
    const [msg, setmsg] = useState('');
    const { id } = useParams();
    const redirect = useRedirect();
    const vehicles = useOptions('/vehicles', setmsg);
    const form = useForm('/income-expenses',
        { vehicle_id: '', trans_date: '', amount: '', remarks: '', type: '' },
        { id, notify: setmsg, onSaved: () => redirect('/payment') },
    );

    return (
        <div className="hold-transition sidebar-mini">
            <div className="wrapper">
                <Menu />
                <div className="content-wrapper">
                    <div className="content-header">
                        <div className="container-fluid">
                            <div className="row mb-2">
                                <div className="col-sm-6">
                                    <h1 className="m-0">Starter Page</h1>
                                </div>
                                <div className="col-sm-6">
                                    <ol className="breadcrumb float-sm-right">
                                        <li className="breadcrumb-item"><a href="#">Home</a></li>
                                        <li className="breadcrumb-item active">Starter Page</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div className="content">
                        <div className="container-fluid">

                            <div className="row">

                                <div className="col-12">
                                    <div className="card card-primary card-outline">
                                        <div className="card-header">
                                            <h5 className="m-0">Add New</h5>
                                        </div>
                                        <div className="card-body">
                                            <h4>{msg}</h4>
                                            <table className='table table-bordered'>
                                                <tbody>
                                                    <tr>
                                                        <th>Vehicle Name</th>
                                                        <td>
                                                            <select {...form.field('vehicle_id')} className='form-control'>
                                                                {
                                                                    vehicles.map((d, i) => {
                                                                        return (
                                                                            <option value={d.id} key={i}  > {d.name} </option>
                                                                        )
                                                                    })
                                                                }
                                                            </select>

                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>Transjection date</th>
                                                        <td><input {...form.field('trans_date')} type='date' className='form-control' /></td>
                                                    </tr>
                                                    <tr>
                                                        <th>Amount</th>
                                                        <td><input {...form.field('amount')} type='number' className='form-control' /></td>
                                                    </tr>
                                                    <tr>
                                                        <th>Remarks</th>
                                                        <td><input {...form.field('remarks')} type='text' className='form-control' /></td>
                                                    </tr>
                                                    <tr>
                                                        <th>Type</th>
                                                        <td>
                                                            <input {...form.radio('type', 'income')} id="html" /><label >Income</label>

                                                            <input {...form.radio('type', 'expense')} id="html" />
                                                                    <label >Expense</label><br />


                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td colSpan={2}><input type='submit' className='btn btn-block btn-primary' value="Save" onClick={form.save} /></td>
                                                    </tr>
                                                </tbody>
                                            </table>

                                        </div>
                                    </div>
                                </div>

                            </div>



                        </div>
                    </div>

                </div>

                <Footer />
            </div>
        </div>
    );

}
