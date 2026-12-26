import React, { useState } from 'react';
import Menu from '../Menu';
import Footer from '../Footer';
import { useReport } from '../hooks';

export default function Booking_report () {
    const [msg, setmsg] = useState('');
    const report = useReport('/reports/bookings', setmsg);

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
                                        <h1 className="m-0">Booking Report</h1>
                                    </div>
                                    <div className="col-sm-6">
                                        <ol className="breadcrumb float-sm-right">
                                            <li className="breadcrumb-item"><a href="#">Home</a></li>
                                            <li className="breadcrumb-item active">Booking Report</li>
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
                                            <div className="card-header form-inline">
                                                <label>From</label>&nbsp;
                                                <input type="date" className="m-0 form-control col-lg-2" {...report.date('from')} />&nbsp;&nbsp;&nbsp;
                                                <label>To</label>&nbsp;
                                                <input type="date" className="m-0 form-control col-lg-2" {...report.date('to')} />&nbsp;&nbsp;&nbsp;
                                                <button className='btn btn-md btn-primary' onClick={report.search}>Generate Report</button>
                                            </div>
                                            <div className="card-body">
                                                {msg && <h4>{msg}</h4>}
<table className='table table-striped table-bordered table-hover'>
                                                    <thead>
                                                        <tr>
                                                            <th>Customer</th>
                                                            <th>Vehicle</th>
                                                            <th>Driver</th>
                                                            <th>Start</th>
                                                            <th>End</th>
                                                            <th>Starting Date</th>
                                                            <th>Amount</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>

                                                        { report.rows.map((booking) => (
                                                                <tr key={ booking.id }>
                                                                    <td>{ booking.customer_name }</td>
                                                                    <td>{ booking.vehicle_name }</td>
                                                                    <td>{ booking.driver_name }</td>
                                                                    <td>{ booking.start_location }</td>
                                                                    <td>{ booking.end_location }</td>
                                                                    <td>{ booking.start_date.replace('T', ' ') }</td>
                                                                    <td>{ booking.amount }</td>
                                                                </tr>
                                                            )) }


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
        </>
    )
}
