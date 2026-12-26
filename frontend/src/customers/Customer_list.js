import React, { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import Menu from '../Menu';
import Footer from '../Footer';
import { useList } from '../hooks';

export default function Customer_list() {
    const [msg, setmsg] = useState('');
    const navigate = useNavigate();
    const list = useList('/customers', setmsg);

    return (
        <div className="hold-transition sidebar-mini">
            <div className="wrapper">
                <Menu />
                <div className="content-wrapper">
                    <div className="content-header">
                        <div className="container-fluid">
                            <div className="row mb-2">
                                <div className="col-sm-6">
                                    <h1 className="m-0">Customers List</h1>
                                </div>
                                <div className="col-sm-6">
                                    <ol className="breadcrumb float-sm-right">
                                        <li className="breadcrumb-item"><a href="#">Home</a></li>
                                        <li className="breadcrumb-item active">Customers List</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div className="content">
                        <div className="container-fluid">

                            <div className='row'>
                                <div className="col-lg-12">
                                    <div className="card card-primary card-outline">
                                        <div className="card-header">
                                            <h5 className="m-0">List</h5>
                                        </div>
                                        <div className="card-body">
                                            {msg && <h4>{msg}</h4>}
<table className='table table-bordered'>
                                                <thead>
                                                    <tr>
                                                        <th>SL</th>
                                                        <th>Name</th>
                                                        <th>Phone</th>
                                                        <th>Email</th>
                                                        <th>Address</th>
                                                        <th>Status</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    {list.rows.map((d, i) =>
                                                        <tr key={i}>
                                                            <td>{list.first + i}</td>
                                                            <td>{d.name}</td>
                                                            <td>{d.phone}</td>
                                                            <td>{d.email}</td>
                                                            <td>{d.address}</td>
                                                            <td>{d.status}</td>
                                                            <td>
                                                                <button className="btn btn-danger" onClick={() => list.remove(d.id)}>Delete</button>
                                                                <button className="btn btn-primary" onClick={() => navigate(`/customersedit/${d.id}`)}>Edit</button>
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
    )
}
