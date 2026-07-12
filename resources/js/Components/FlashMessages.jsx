import { useState, useEffect } from 'react';
import { usePage } from '@inertiajs/react';
import { CheckCircle, AlertCircle, X } from 'lucide-react';

export default function FlashMessages() {
    const { flash, errors } = usePage().props;
    const [showSuccess, setShowSuccess] = useState(false);
    const [showError, setShowError] = useState(false);

    useEffect(() => {
        if (flash?.success) {
            setShowSuccess(true);
        }
        if (flash?.error) {
            setShowError(true);
        }
    }, [flash]);

    const hasErrors = errors && Object.keys(errors).length > 0;
    const errorList = hasErrors ? Object.values(errors) : [];

    return (
        <>
            {/* Success Message */}
            {flash?.success && showSuccess && (
                <div className="mb-6 p-4 bg-emerald-50 border border-emerald-100 text-emerald-800 rounded-2xl flex items-center gap-3 shadow-sm animate-fade-in">
                    <CheckCircle className="w-5 h-5 text-emerald-500 flex-shrink-0" />
                    <div className="text-sm font-medium flex-1">{flash.success}</div>
                    <button
                        onClick={() => setShowSuccess(false)}
                        className="text-emerald-400 hover:text-emerald-600"
                    >
                        <X className="w-4 h-4" />
                    </button>
                </div>
            )}

            {/* Error Message */}
            {flash?.error && showError && (
                <div className="mb-6 p-4 bg-rose-50 border border-rose-100 text-rose-800 rounded-2xl flex items-center gap-3 shadow-sm">
                    <AlertCircle className="w-5 h-5 text-rose-500 flex-shrink-0" />
                    <div className="text-sm font-medium flex-1">{flash.error}</div>
                    <button
                        onClick={() => setShowError(false)}
                        className="text-rose-400 hover:text-rose-600"
                    >
                        <X className="w-4 h-4" />
                    </button>
                </div>
            )}

            {/* Validation Errors */}
            {hasErrors && (
                <div className="mb-6 p-4 bg-rose-50 border border-rose-100 text-rose-800 rounded-2xl flex flex-col gap-1 shadow-sm">
                    <div className="flex items-center gap-3">
                        <AlertCircle className="w-5 h-5 text-rose-500" />
                        <div className="text-sm font-bold">Terjadi Kesalahan Validasi:</div>
                    </div>
                    <ul className="list-disc list-inside text-xs mt-2 space-y-0.5 text-rose-700 pl-2">
                        {errorList.map((error, index) => (
                            <li key={index}>{error}</li>
                        ))}
                    </ul>
                </div>
            )}
        </>
    );
}
