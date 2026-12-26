import React, { useState } from 'react';
import { NavLink, useNavigate } from 'react-router-dom';
import Menu from '../Menu';
import Footer from '../Footer';
import Pager from '../Pager';
import { useList } from '../hooks';

export default function Booking_list () {
    const [msg, setmsg] = useState('');
    const navigate = useNavigate();
    const list = useList('/bookings', setmsg);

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
                                        <h1 className="m-0">Manage Booking Data</h1>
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
                                                <h3 className="card-title">Booking List</h3>&nbsp;
                                                <div className="card-title" style={{ paddingLeft: '20px' }}>
                                                    <NavLink to="/bookingreport"><button type="" className='btn btn-sm btn-outline-primary'>Check Report</button></NavLink>
                                                </div>
                                                <div className="card-tools">
                                                </div>
                                            </div>
                                            {/* <!-- /.card-header --> */ }
                                            <div className="card-body table-responsive p-0">
                                                {msg && <h4 className="p-2">{msg}</h4>}
<table className="table table-hover text-nowrap">
                                                    <thead>
                                                        <tr>
                                                            <th>SL</th>
                                                            <th>Customer</th>
                                                            <th>Vehicle</th>
                                                            <th>Trip Start</th>
                                                            <th>Trip End</th>
                                                            <th>Trip Status</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        { list.rows.map((d, i) =>
                                                        {
                                                            return (
                                                                <tr key={ i }>
                                                                    <td>{list.first + i}</td>
                                                                    <td>{ d.customer_name }</td>
                                                                    <td>{ d.vehicle_name }</td>
                                                                    <td>{ d.start_date.replace('T', ' ') }</td>
                                                                    <td>{ d.end_date.replace('T', ' ') }</td>
                                                                    <td>{ d.status }</td>
                                                                    <td>
                                                                        <button onClick={ () => navigate(`/bookingedit/${d.id}`) } className="btn btn-xs btn-secondary">Assign Driver</button>&nbsp;&nbsp;
                                                                        <button onClick={ () => navigate(`/bookingview/${d.id}`) } className="btn btn-xs btn-success">View</button>&nbsp;&nbsp;
                                                                        <button onClick={ () => navigate(`/bookingedit/${d.id}`) } className="btn btn-xs btn-primary">Edit</button>&nbsp;&nbsp;
                                                                        <button onClick={ () => list.remove(d.id) } className="btn btn-xs btn-danger">Delete</button>
                                                                    </td>
                                                                </tr>
                                                            )
                                                        }) }
                                                    </tbody>
                                                </table>
<Pager {...list.pager} />
                                            </div>
                                            {/* <!-- /.card-body --> */ }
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
