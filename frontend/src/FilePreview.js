import React from 'react';

/** The uploaded file of a record: a picture, or a link when it is a PDF. */
export default function FilePreview({ url, ...size }) {
    if (!url) {
        return null;
    }
    return (
        <a href={url} target="_blank" rel="noreferrer">
            {new URL(url).pathname.endsWith('.pdf') ? 'Open document' : <img src={url} alt="Uploaded file" {...size} />}
        </a>
    );
}
