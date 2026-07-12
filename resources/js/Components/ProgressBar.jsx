export default function ProgressBar({ label, value, color = 'emerald' }) {
    const colorClasses = {
        emerald: 'bg-emerald-500',
        blue: 'bg-blue-500',
        rose: 'bg-rose-500',
        teal: 'bg-teal-500',
    };

    return (
        <div className="space-y-1">
            <div className="flex justify-between text-xs font-semibold text-slate-600">
                <span>{label}</span>
                <span>{value}%</span>
            </div>
            <div className="w-full bg-slate-100 rounded-full h-1.5">
                <div
                    className={`${colorClasses[color]} h-1.5 rounded-full transition-all duration-300`}
                    style={{ width: `${value}%` }}
                />
            </div>
        </div>
    );
}
