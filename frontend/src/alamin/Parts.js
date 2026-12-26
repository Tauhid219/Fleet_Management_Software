import React, { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import Menu from '../Menu';
import Footer from '../Footer';
import { useForm, useList } from '../hooks';

const Parts = () => {
    const [msg, setmsg] = useState('');
    const navigate = useNavigate();
    const list = useList('/parts', setmsg);
    const form = useForm('/parts', { name: '', details: '', status: '' }, { notify: setmsg, onSaved: list.reload });

    return (
        <div className="hold-transition sidebar-mini">
            <div className="wrapper">
                <Menu />
                <div className="content-wrapper">
                    <div className="content-header">
                        <div className="container-fluid">
                            <div className="row mb-2">
                                <div className="col-sm-6">
                                    <h1 className="m-0">Parts Section</h1>
                                </div>
                                <div className="col-sm-6">
                                    <ol className="breadcrumb float-sm-right">
                                        <li className="breadcrumb-item"><a href="#">Home</a></li>
                                        <li className="breadcrumb-item active">Parts List</li>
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
                                            <h5 className="m-0">Add New Parts</h5>
                                        </div>
                                        <div className="card-body">
                                            <h4>{msg}</h4>
                                            <table className='table table-bordered'>
                                                <tbody>
                                                    <tr>
                                                        <th>Name</th>
                                                        <td><input {...form.field('name')} type='text' className='form-control' /></td>
                                                    </tr>
                                                    <tr>
                                                        <th>Details</th>
                                                        <td><input {...form.field('details')} type='text' className='form-control' /></td>
                                                    </tr>
                                                    <tr>
                                                        <th>Status</th>
                                                        <td>
                                                            <input {...form.radio('status', 'active')} /> Active
                                                            <input {...form.radio('status', 'inactive')} /> Inactive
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

                            <div className="row">
                                <div className="col-lg-12">
                                    <div className="card card-primary card-outline">
                                        <div className="card-header">
                                            <h5 className="m-0">List OF Parts</h5>
                                        </div>
                                        <div className="card-body">
                                            <table className='table table-bordered'>
                                                <thead>
                                                    <tr>
                                                        <th>SL</th>
                                                        <th>Name</th>
                                                        <th>Details</th>
                                                        <th>Status</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    {list.rows.map((d, i) =>
                                                        <tr key={i}>
                                                            <td>{list.first + i}</td>
                                                            <td>{d.name}</td>
                                                            <td>{d.details}</td>
                                                            <td>{d.status}</td>
                                                            <td>
                                                                <button onClick={() => navigate(`/parts_edit/${d.id}`)} className="btn btn-primary btn-xs">Edit</button>
                                                                <button onClick={() => list.remove(d.id)} className="btn btn-danger btn-xs">Delete</button>
                                                            </td>
                                                        </tr>
                                                    )}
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
export default Parts
