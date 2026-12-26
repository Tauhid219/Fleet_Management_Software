import React, { useState } from 'react';
import { useParams } from 'react-router-dom';
import Menu from '../Menu';
import Footer from '../Footer';
import { useForm, useOptions, useRedirect } from '../hooks';

const Editstock = () => {
    const [msg, setmsg] = useState('');
    const { id } = useParams();
    const redirect = useRedirect();
    const parts = useOptions('/parts', setmsg);
    const form = useForm('/part-stock-outs',
        { part_id: '', qty: '', out_date: '' },
        { id, notify: setmsg, onSaved: () => redirect('/stock-out') },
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
                                    <h1 className="m-0">Edit Stock Out</h1>
                                </div>
                                <div className="col-sm-6">
                                    <ol className="breadcrumb float-sm-right">
                                        <li className="breadcrumb-item"><a href="#">Home</a></li>
                                        <li className="breadcrumb-item active">Edit Stock Out</li>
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
                                            <h5 className="m-0">Edit Stock Entry</h5>
                                        </div>
                                        <div className="card-body">

                                            {msg && (
                                                <div className="alert alert-info" role="alert">
                                                    {msg}
                                                </div>
                                            )}



                                            <table className='table table-bordered'>
                                                <tbody>
                                                    <tr>

                                                        <th>Select item</th>
                                                        <td>
                                                            <select {...form.field('part_id')} className="form-control">

                                                                {parts.map((d, i) =>
                                                                    <option value={`${d.id}`} key={i}>{d.name}</option>
                                                                )}
                                                            </select>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>Quantity</th>
                                                        <td><input {...form.field('qty')} type='text' className='form-control' /></td>
                                                    </tr>
                                                    <tr>
                                                        <th>Date</th>
                                                        <td><input {...form.field('out_date')} type='date' className='form-control' /></td>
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

export default Editstock;
