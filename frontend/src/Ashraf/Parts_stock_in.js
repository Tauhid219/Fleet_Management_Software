import React, { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import Menu from '../Menu';
import Footer from '../Footer';
import Pager from '../Pager';
import { useForm, useList, useOptions } from '../hooks';

const Parts_stock_in = () => {
    const [msg, setmsg] = useState('');
    const navigate = useNavigate();
    const parts = useOptions('/parts', setmsg);
    const list = useList('/part-stock-ins', setmsg);
    const form = useForm('/part-stock-ins',
        { part_id: '', price: '', qty: '', purchase_date: '' },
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
                                    <h1 className="m-0">Parts Stock in</h1>

                                </div>
                                <div className="col-sm-6">
                                    <ol className="breadcrumb float-sm-right">
                                        <li className="breadcrumb-item"><a href="#">Home</a></li>
                                        <li className="breadcrumb-item active">Stock in</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div className="content">
                        <div className="container-fluid">
                            <div className="row">

                                <div className="col-lg-10">
                                    <div className="card card-primary card-outline">
                                        <div className="card-header">
                                            <h4 className='m-0'>{msg}</h4>
                                        </div>
                                        <div className="card-body">
                                            <table className='table table-bordered'>
                                                <tbody>
                                                    <tr>

                                                        <th>Select item</th>
                                                        <td>
                                                            <select {...form.field('part_id')} className="form-control">
                                                                <option value="">Select Parts</option>
                                                                {parts.map((d, i) =>
                                                                    <option value={`${d.id}`} key={i}>{d.name}</option>
                                                                )}
                                                            </select>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>Price</th>
                                                        <td><input {...form.field('price')} type='text' className='form-control' /></td>
                                                    </tr>
                                                    <tr>
                                                        <th>Quantity</th>
                                                        <td><input {...form.field('qty')} type='text' className='form-control' /></td>
                                                    </tr>
                                                    <tr>
                                                        <th>Date</th>
                                                        <td><input {...form.field('purchase_date')} type='date' className='form-control' /></td>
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
                                            <h5 className="m-0">List</h5>
                                        </div>
                                        <div className="card-body">
                                            <table className='table table-striped table-bordered table-hover'>
                                                <thead>
                                                    <tr>
                                                        <th>SL</th>
                                                        <th>Name</th>
                                                        <th>Price</th>
                                                        <th>Quantity</th>
                                                        <th>Stock_in Date</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    {list.rows.map((d, i) =>
                                                        <tr key={i}>
                                                            <td>{list.first + i}</td>
                                                            <td>{d.part_name}</td>
                                                            <td>{d.price}</td>
                                                            <td>{d.qty}</td>
                                                            <td>{d.purchase_date}</td>
                                                            <td>
                                                                <button onClick={() => navigate(`/editPartsin/${d.id}`)} className='btn btn-primary'>Edit</button>
                                                                <button onClick={() => list.remove(d.id)} className='btn btn-danger'>Delete</button>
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

export default Parts_stock_in;
