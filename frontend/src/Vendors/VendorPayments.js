import React, { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import Menu from '../Menu';
import Footer from '../Footer';
import Pager from '../Pager';
import VendorPaymentForm from './VendorPaymentForm';
import { useList } from '../hooks';

export default function VendorPayments() {
    const [msg, setmsg] = useState('');
    const navigate = useNavigate();
    const list = useList('/vendor-payments', setmsg);

    return (
        <div className="hold-transition sidebar-mini">
            <div className="wrapper">
                <Menu />
                <div className="content-wrapper">
                    <div className="content-header">
                        <div className="container-fluid">
                            <div className="row mb-2">
                                <div className="col-sm-6">
                                    <h1 className="m-0">Vendor Payments</h1>
                                </div>
                                <div className="col-sm-6">
                                    <ol className="breadcrumb float-sm-right">
                                        <li className="breadcrumb-item"><a href="#">Home</a></li>
                                        <li className="breadcrumb-item active">Vendor Payments</li>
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
                                            <h5 className="m-0">Add New</h5>
                                        </div>
                                        <div className="card-body">
                                            <h4>{msg}</h4>
                                            {/* A new key loads the amounts due again. */}
                                            <VendorPaymentForm key={list.version} notify={setmsg} onSaved={list.reload} />
                                        </div>
                                    </div>
                                </div>
                                <div className="col-lg-12">
                                    <div className="card card-primary card-outline">
                                        <div className="card-header">
                                            <h5 className="m-0">List</h5>
                                        </div>
                                        <div className="card-body">
                                            <table className='table table-bordered'>
                                                <thead>
                                                    <tr>
                                                        <th>SL</th>
                                                        <th>Vendor Name</th>
                                                        <th>Car Name</th>
                                                        <th>Details</th>
                                                        <th>Payment Date</th>
                                                        <th>Amount</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    {list.rows.map((d, i) =>
                                                        <tr key={d.id}>
                                                            <td>{list.first + i}</td>
                                                            <td>{d.vendor_name}</td>
                                                            <td>{d.vehicle_name}</td>
                                                            <td>{d.maintenance_details}</td>
                                                            <td>{d.payment_date}</td>
                                                            <td>{d.paid_amount}</td>
                                                            <td>
                                                                <button onClick={() => list.remove(d.id)} className='btn btn-sm btn-danger'>Delete</button>
                                                                <button onClick={() => navigate(`/vendorpaymentedit/${d.id}`)} className='btn btn-sm btn-primary'>Edit</button>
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
