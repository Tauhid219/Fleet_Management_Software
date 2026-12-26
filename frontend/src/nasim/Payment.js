import React, { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import Menu from '../Menu';
import Footer from '../Footer';
import Pager from '../Pager';
import { useForm, useList, useOptions } from '../hooks';

export default function Payment() {
    const [msg, setmsg] = useState('');
    const navigate = useNavigate();
    const vehicles = useOptions('/vehicles', setmsg);
    const list = useList('/income-expenses', setmsg);
    const form = useForm('/income-expenses',
        { vehicle_id: '', trans_date: '', amount: '', remarks: '', type: '' },
        { notify: setmsg, onSaved: list.reload },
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
                                    <h1 className="m-0">Additional Expense</h1>
                                </div>
                                <div className="col-sm-6">
                                    <ol className="breadcrumb float-sm-right">
                                        <li className="breadcrumb-item"><a href="#">Home</a></li>
                                        <li className="breadcrumb-item active">Add Expense</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div className="content">
                        <div className="container-fluid">

                            <div className="row">

                                <div className="col-lg-12">
                                    <div className="card card-primary card-outline">
                                        <div className="card-header">
                                            <h5 className="m-0">Add Expense</h5>
                                        </div>
                                        <div className="card-body">
                                            <h4>{msg}</h4>
                                            <table className='table table-bordered'>
                                                <tbody>
                                                    <tr>
                                                        <th>Vehicle Name</th>
                                                        <td>
                                                            <select {...form.field('vehicle_id')} className='form-control'>
                                                                <option value='' key=''>Select One</option>
                                                                {vehicles.map((d, i) =>
                                                                    <option value={`${d.id}`} key={i} >{d.name} </option>
                                                                )}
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
                                <div className="col-lg-12">
                                    <div className="card card-primary card-outline">
                                        <div className="card-header">
                                            <h5 className="m-0">Payment Expense List</h5>
                                        </div>
                                        <div className="card-body">
                                            <table className='table table-bordered'>
                                                <thead>
                                                    <tr>
                                                        <th>SL</th>
                                                        <th>Vehicle Name</th>
                                                        <th>Tranjection Date</th>
                                                        <th>Amount</th>
                                                        <th>Remerks</th>
                                                        <th>Type</th>
                                                        <th colSpan={2}>Action</th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    {list.rows.map((d, i) =>

                                                        <tr key={i}>
                                                            <td>{list.first + i}</td>
                                                            <td>{d.vehicle_name}</td>
                                                            <td>{d.trans_date}</td>
                                                            <td>{d.amount}</td>
                                                            <td>{d.remarks}</td>
                                                            <td>{d.type}</td>
                                                            <td>
                                                                <button className='btn btn-primary btn-sm' onClick={() => navigate(`/editpay/${d.id}`)}  > Edit</button>

                                                            </td>
                                                            <td>
                                                                <button className='btn btn-danger btn-sm' onClick={() => list.remove(d.id)}  > Delete</button>
                                                            </td>
                                                        </tr>
                                                    )}
                                                </tbody>
                                            </table>
<Pager {...list.pager} />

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
