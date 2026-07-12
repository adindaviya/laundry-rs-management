export default function StatusBadge({ status, type = 'default' }) {
    const variants = {
        // Machine status
        'Aktif': 'bg-emerald-50 text-emerald-600',
        'Maintenance': 'bg-amber-50 text-amber-600',
        'Rusak': 'bg-rose-50 text-rose-600',

        // Linen status
        'Bersih': 'bg-emerald-50 text-emerald-600',
        'Kotor': 'bg-amber-50 text-amber-600',

        // Batch/Laundry status
        'Menunggu': 'bg-slate-100 text-slate-600',
        'Pencucian': 'bg-amber-50 text-amber-600',
        'Pengeringan': 'bg-cyan-50 text-cyan-600',
        'Penyetrikaan': 'bg-blue-50 text-blue-600',

        // Stok status
        'Aman': 'bg-emerald-50 text-emerald-600',
        'Menipis': 'bg-amber-50 text-amber-600',
        'Habis': 'bg-rose-50 text-rose-600',

        // Distribusi status
        'Dikirim': 'bg-blue-50 text-blue-600',
        'Diterima': 'bg-emerald-50 text-emerald-600',

        // Shipping status
        'Menunggu Pengiriman': 'bg-amber-50 text-amber-600',
        'Dalam Perjalanan': 'bg-sky-50 text-sky-600',
        'Sudah Diterima': 'bg-emerald-50 text-emerald-600',

        // Stock log activity
        'Pemasukan': 'bg-emerald-50 text-emerald-600',
        'Pengambilan': 'bg-blue-50 text-blue-600',

        // User role
        'admin': 'bg-rose-50 text-rose-600',
        'pegawai': 'bg-emerald-50 text-emerald-600',

        // User status
        'aktif': 'bg-blue-50 text-blue-600',
        'nonaktif': 'bg-slate-100 text-slate-600',

        // Order priority
        'High': 'bg-amber-500/10 text-amber-600',
        'Medium': 'bg-amber-400/10 text-amber-500',
        'Normal': 'bg-slate-100 text-slate-500',

        // Order status
        'Diproses': 'bg-blue-50 text-blue-600',
        'Distribusi': 'bg-cyan-50 text-cyan-600',
        'Selesai': 'bg-emerald-50 text-emerald-600',
    };

    const sizeClasses = type === 'priority'
        ? 'inline-flex px-2 py-0.5 rounded text-[10px] font-bold'
        : type === 'machine'
        ? 'inline-flex px-2 py-0.5 rounded font-semibold'
        : 'inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold';

    return (
        <span className={`${sizeClasses} ${variants[status] || 'bg-slate-50 text-slate-600'}`}>
            {status}
        </span>
    );
}
