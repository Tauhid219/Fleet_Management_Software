import React, { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import Menu from '../Menu';
import Footer from '../Footer';
import Pager from '../Pager';
import { useList } from '../hooks';

export default function Driver_payment_list() {
    const [msg, setmsg] = useState('');
    const navigate = useNavigate();
    const list = useList('/driver-payments', setmsg);

    return (
        <>
            <div className="hold-transition sidebar-mini">
                <div className="wrapper">
                    <Menu />
                    <div className="content-wrapper">
                        <div className="content-header">
                            <div className="container-fluid">
                                <div className="row mb-2">
                                    <div className="col-sm-6">
                                        <h1 className="m-0">Manage Driver Payment Data</h1>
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
                                    <div className="col-lg-12">
                                        <div className="card">
                                            <div className="card-header">
                                                <h3 className="card-title">Payment List</h3>

                                                <div className="card-tools">
                                                </div>
                                            </div>
                                            {/* <!-- /.card-header --> */}
                                            <div className="card-body table-responsive p-0">
                                                {msg && <h4 className="p-2">{msg}</h4>}
<table className="table table-hover text-nowrap">
                                                    <thead>
                                                        <tr>
                                                            <th>SL</th>
                                                            <th>Driver</th>
                                                            <th>Travel Date</th>
                                                            <th>Amount</th>
                                                            <th>Remarks</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        {list.rows.map((f, i) =>
                                                            <tr key={i}>
                                                                <td>{list.first + i}</td>
                                                                <td>{f.driver_name}</td>
                                                                <td>{f.trans_date}</td>
                                                                <td>{f.amount}</td>
                                                                <td>{f.remarks}</td>
                                                                <td>
                                                                <button onClick={() => navigate(`/paymentedit/${f.id}`)} className="btn btn-xs btn-primary">Edit</button>
                                                                <button onClick={() => list.remove(f.id)} className="btn btn-xs btn-danger">Delete</button>
                                                                </td>
                                                            </tr>
                                                        )} 
                                                    </tbody>
                                                </table>
<Pager {...list.pager} />
                                            </div>
                                            {/* <!-- /.card-body --> */}
                                        </div>
                                    </div>

                                </div>

                            </div>
                        </div>

                    </div>

                    <Footer />
                </div>
            </div>
        </>
    )
}
