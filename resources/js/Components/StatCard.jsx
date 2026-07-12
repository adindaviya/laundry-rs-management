export default function StatCard({ label, value, icon: Icon, color = 'teal' }) {
    const colorClasses = {
        teal: 'bg-teal-50 text-teal-600',
        emerald: 'bg-emerald-50 text-emerald-600',
        amber: 'bg-amber-50 text-amber-600',
        blue: 'bg-blue-50 text-blue-600',
        rose: 'bg-rose-50 text-rose-600',
    };

    return (
        <div className="bg-white rounded-2xl border border-slate-100 p-6 flex items-center justify-between shadow-sm">
            <div className="space-y-1">
                <span className="text-xs text-slate-400 font-semibold tracking-wider uppercase block">
                    {label}
                </span>
                <span className="text-3xl font-extrabold text-slate-800 block">
                    {value}
                </span>
            </div>
            <div className={`w-12 h-12 rounded-2xl ${colorClasses[color]} flex items-center justify-center text-lg`}>
                <Icon className="w-6 h-6" />
            </div>
        </div>
    );
}
