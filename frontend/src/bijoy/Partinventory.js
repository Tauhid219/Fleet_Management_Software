import React, { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import Menu from '../Menu';
import Footer from '../Footer';
import { useOptions } from '../hooks';

const Partinventory = () => {
    const [msg, setmsg] = useState('');
    const navigate = useNavigate();
    const [search, setSearch] = useState('');
    const parts = useOptions('/parts', setmsg);
    const found = parts.filter((part) => part.name.toLowerCase().includes(search.toLowerCase()));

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
                                        <li className="breadcrumb-item active">Parts Inventory</li>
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
                                            <input type="search" className="m-0 form-control col-lg-3" placeholder='Search parts here' onChange={(e) => setSearch(e.target.value)} value={search}/>
                                        </div>
                                        <div className="card-body">
                                            {msg && <h4>{msg}</h4>}
<table className='table table-striped table-bordered table-hover'>
                                                <thead>
                                                    <tr>
                                                        <th>SL</th>
                                                        <th>Name</th>
                                                        <th>Description</th>
                                                        <th>Stock</th>
                                                        <th>Status</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    {found.map((d,i)=>
                                                    <tr key={i}>
                                                        <td>{i+1}</td>
                                                        <td>{d.name}</td>
                                                        <td>{d.details}</td>
                                                        <td>{d.stock}</td>
                                                        <td>{d.status}</td>
                                                        <td>
                                                        <button type="button" class="btn btn-outline-info btn-sm" onClick={() => navigate(`/stock-details/${d.id}`)}>Details</button>
                                                        </td>
                                                    </tr>
                                                    )}

                                                {parts.length > 0 && found.length === 0 && <tr><td colSpan={6}>No parts available in this name</td></tr>}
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

export default Partinventory;
