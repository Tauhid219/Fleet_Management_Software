import React from 'react';

/** Previous and next page of a list; hidden when everything fits on one page. */
export default function Pager({ meta, setPage }) {
    if (!meta || meta.last_page <= 1) {
        return null;
    }
    const { current_page: page, last_page: last, total } = meta;

    return (
        <div className="d-flex justify-content-between align-items-center p-2">
            <span>Page {page} of {last} ({total} records)</span>
            <div>
                <button className="btn btn-sm btn-outline-primary" disabled={page <= 1} onClick={() => setPage(page - 1)}>Previous</button>&nbsp;
                <button className="btn btn-sm btn-outline-primary" disabled={page >= last} onClick={() => setPage(page + 1)}>Next</button>
            </div>
        </div>
    );
}
