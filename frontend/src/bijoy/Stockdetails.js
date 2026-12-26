import React, { useState } from 'react';
import { useParams } from 'react-router-dom';
import Menu from '../Menu';
import Footer from '../Footer';
import { useReport } from '../hooks';

const Stockdetails = () => {
    const [msg, setmsg] = useState('');
    const { id } = useParams();
    const report = useReport(`/parts/${id}/stock-report`, setmsg);

    return (
        <div className="hold-transition sidebar-mini">
            <div className="wrapper">
                <Menu />
                <div className="content-wrapper">
                    <div className="content-header">
                        <div className="container-fluid">
                            <div className="row mb-2">
                                <div className="col-sm-6">
                                    <h1 className="m-0">Parts Inventory</h1>
                                </div>
                                <div className="col-sm-6">
                                    <ol className="breadcrumb float-sm-right">
                                        <li className="breadcrumb-item"><a href="#">Home</a></li>
                                        <li className="breadcrumb-item active">Parts Inventory Details</li>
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
                                            <input type="date" className="m-0 form-control col-lg-2" {...report.date('to')} />
                                            <button onClick={report.search}>Search</button>
                                        </div>
                                        <div className="card-body">
                                            {msg && <h4>{msg}</h4>}
<table className='table table-striped table-bordered table-hover'>
                                                <thead>
                                                    <tr>
                                                        <th>SL</th>
                                                        <th>date</th>
                                                        <th>Stock in</th>
                                                        <th>stock out</th>
                                                        <th>Maintanence</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                {report.rows.map((d,t)=>{
                                                    return (
                                                        <tr key={t}>
                                                            <td>{t+1}</td>
                                                            <td>{d.date}</td>
                                                            <td>{d.in}</td>
                                                            <td>{d.out}</td>
                                                            <td>{d.maintenance}</td>
                                                        </tr>
                                                    )
                                                })}
                                                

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

export default Stockdetails;
