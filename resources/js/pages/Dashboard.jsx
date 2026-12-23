import { Head, Link } from '@inertiajs/react';
import {
    Activity,
    ArrowDownToLine,
    ArrowRight,
    Banknote,
    Boxes,
    BriefcaseBusiness,
    CalendarDays,
    ChartNoAxesCombined,
    CircleDollarSign,
    ClipboardList,
    CreditCard,
    Gauge,
    LayoutDashboard,
    LogOut,
    Menu,
    Package,
    PackagePlus,
    Palette,
    Search,
    ShieldCheck,
    ShoppingBag,
    Smartphone,
    UsersRound,
    Wrench,
    X,
} from 'lucide-react';
import { useEffect, useState } from 'react';

const currency = new Intl.NumberFormat('en-NG', {
    style: 'currency',
    currency: 'NGN',
    maximumFractionDigits: 0,
});

const compactCurrency = new Intl.NumberFormat('en-NG', {
    style: 'currency',
    currency: 'NGN',
    notation: 'compact',
    maximumFractionDigits: 1,
});

const navigation = [
    {
        label: 'Workspace',
        items: [
            { label: 'Dashboard', href: '/', icon: LayoutDashboard, active: true },
            { label: 'Inventory', href: '/inventory', icon: Boxes },
            { label: 'Stock entry', href: '/inventory/bulk-stock', icon: PackagePlus },
            { label: 'Bulk pricing', href: '/inventory/bulk-prices', icon: Banknote, roles: ['admin'] },
        ],
    },
    {
        label: 'Operations',
        items: [
            { label: 'Point of sale', href: '/sales/pos', icon: ShoppingBag },
            { label: 'Repairs', href: '/repairs', icon: Wrench },
            { label: 'Returns', href: '/returns', icon: ArrowDownToLine, roles: ['admin', 'sub-admin'] },
            { label: 'Customers & debts', href: '/customers', icon: UsersRound, roles: ['admin', 'sub-admin'] },
        ],
    },
    {
        label: 'Insights',
        items: [
            { label: 'Sales history', href: '/sales/history', icon: ClipboardList, roles: ['admin', 'sub-admin'] },
        ],
    },
];

const managementNavigation = [
    { label: 'Daily closing', href: '/reports/closing', icon: CalendarDays },
    { label: 'Income statement', href: '/reports/income-statement', icon: CircleDollarSign },
    { label: 'Expenses', href: '/expenses', icon: CreditCard },
];

const adminNavigation = [
    { label: 'Low stock', href: '/inventory/low-stock', icon: Package },
    { label: 'Stock analysis', href: '/inventory/analyze', icon: ChartNoAxesCombined },
    { label: 'Product attributes', href: '/attributes', icon: Search },
    { label: 'Audit log', href: '/audit-log', icon: Activity },
    { label: 'Manage users', href: '/users', icon: ShieldCheck },
];

const themeOptions = [
    { value: 'theme-business-light', label: 'Emerald Prestige' },
    { value: 'theme-corporate-dark', label: 'Midnight Amber' },
    { value: 'theme-cyber-original', label: 'Cyber Command' },
];

function getGreeting() {
    const hour = new Date().getHours();

    if (hour < 12) {
        return 'Good morning';
    }

    if (hour < 17) {
        return 'Good afternoon';
    }

    return 'Good evening';
}

function formatCurrency(value) {
    return currency.format(Number(value) || 0);
}

function formatCompactCurrency(value) {
    return compactCurrency.format(Number(value) || 0);
}

function NavigationLink({ item, onNavigate }) {
    const Icon = item.icon;

    if (item.active) {
        return (
            <Link href={item.href} className="hub-nav-link active" onClick={onNavigate}>
                <Icon size={17} strokeWidth={1.8} />
                <span>{item.label}</span>
            </Link>
        );
    }

    return (
        <a href={item.href} className="hub-nav-link" onClick={onNavigate}>
            <Icon size={17} strokeWidth={1.8} />
            <span>{item.label}</span>
        </a>
    );
}

function useAnimatedValue(value) {
    const target = Number(value) || 0;
    const [animatedValue, setAnimatedValue] = useState(0);

    useEffect(() => {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            setAnimatedValue(target);

            return undefined;
        }

        const duration = 950;
        let frame;
        let startedAt;

        function animate(timestamp) {
            startedAt ??= timestamp;
            const progress = Math.min((timestamp - startedAt) / duration, 1);
            const easedProgress = 1 - ((1 - progress) ** 3);

            setAnimatedValue(target * easedProgress);

            if (progress < 1) {
                frame = requestAnimationFrame(animate);
            }
        }

        frame = requestAnimationFrame(animate);

        return () => cancelAnimationFrame(frame);
    }, [target]);

    return animatedValue;
}

function ThemeSelector() {
    const [theme, setTheme] = useState('theme-business-light');

    useEffect(() => {
        const savedTheme = localStorage.getItem('khadilu-theme');
        const activeTheme = themeOptions.some((option) => option.value === savedTheme)
            ? savedTheme
            : 'theme-business-light';

        document.documentElement.className = activeTheme;
        setTheme(activeTheme);
    }, []);

    function changeTheme(event) {
        const nextTheme = event.target.value;

        if (!themeOptions.some((option) => option.value === nextTheme)) {
            return;
        }

        document.documentElement.className = nextTheme;
        localStorage.setItem('khadilu-theme', nextTheme);
        setTheme(nextTheme);
    }

    return (
        <label className="hub-theme-control">
            <span className="hub-theme-label"><Palette size={14} /> Appearance</span>
            <select className="hub-theme-select" value={theme} onChange={changeTheme}>
                {themeOptions.map((option) => (
                    <option value={option.value} key={option.value}>{option.label}</option>
                ))}
            </select>
        </label>
    );
}

function Sidebar({ user, csrfToken, isOpen, onNavigate }) {
    const isAdmin = user?.role === 'admin';
    const canViewManagement = ['admin', 'sub-admin'].includes(user?.role);
    const initials = user?.full_name?.trim()?.charAt(0)?.toUpperCase() || 'K';

    return (
        <>
            <aside className={`hub-sidebar${isOpen ? ' open' : ''}`}>
                <a className="hub-brand" href="/" onClick={onNavigate}>
                    <span className="hub-brand-mark"><Smartphone size={22} strokeWidth={2.2} /></span>
                    <span>
                        <span className="hub-brand-name">Khadilu</span>
                        <span className="hub-brand-caption">PHONE HUB · WORKSPACE</span>
                    </span>
                </a>

                <nav className="hub-nav" aria-label="Main navigation">
                    {navigation.map((group) => {
                        const visibleItems = group.items.filter((item) => !item.roles || item.roles.includes(user?.role));

                        return visibleItems.length > 0 && (
                            <div className="hub-nav-group" key={group.label}>
                                <div className="hub-nav-label">{group.label}</div>
                                {visibleItems.map((item) => (
                                    <NavigationLink item={item} key={item.label} onNavigate={onNavigate} />
                                ))}
                            </div>
                        );
                    })}

                    {canViewManagement && (
                        <div className="hub-nav-group">
                            <div className="hub-nav-label">Management</div>
                            {managementNavigation.map((item) => (
                                <NavigationLink item={item} key={item.label} onNavigate={onNavigate} />
                            ))}
                        </div>
                    )}

                    {isAdmin && (
                        <div className="hub-nav-group">
                            <div className="hub-nav-label">Administration</div>
                            {adminNavigation.map((item) => (
                                <NavigationLink item={item} key={item.label} onNavigate={onNavigate} />
                            ))}
                        </div>
                    )}
                </nav>

                <div className="hub-sidebar-bottom">
                    <ThemeSelector />
                    <a className="hub-user-card" href="/profile">
                        <span className="hub-avatar">{initials}</span>
                        <span className="hub-user-copy">
                            <span className="hub-user-name">{user?.full_name || 'Khadilu teammate'}</span>
                            <span className="hub-user-role">{user?.role || 'Staff'} account</span>
                        </span>
                    </a>
                    <form action="/logout" method="post">
                        <input type="hidden" name="_token" value={csrfToken || ''} />
                        <button className="hub-nav-link hub-logout" type="submit" title="Sign out">
                            <LogOut size={17} strokeWidth={1.8} />
                            <span>Sign out</span>
                        </button>
                    </form>
                </div>
            </aside>
            <button
                type="button"
                aria-label="Close navigation"
                className={`hub-mobile-overlay${isOpen ? ' visible' : ''}`}
                onClick={onNavigate}
            />
        </>
    );
}

function StatCard({ label, value, detail, icon: Icon, tone, href }) {
    const animatedValue = useAnimatedValue(value);

    return (
        <a className="hub-stat-card" href={href}>
            <span className="hub-stat-accent" />
            <span className="hub-stat-top">
                <span className="hub-stat-label">{label}</span>
                <span className={`hub-stat-icon ${tone}`}><Icon size={17} strokeWidth={1.9} /></span>
            </span>
            <span className="hub-stat-value" title={formatCurrency(value)} aria-label={formatCurrency(value)}>
                {formatCompactCurrency(animatedValue)}
            </span>
            <span className="hub-stat-foot">{detail}</span>
        </a>
    );
}

function SalesChart({ labels, values }) {
    const safeValues = values.length ? values.map((value) => Number(value) || 0) : [0];
    const max = Math.max(...safeValues, 1);
    const width = 760;
    const height = 220;
    const left = 30;
    const right = 744;
    const top = 18;
    const bottom = 178;
    const points = safeValues.map((value, index) => {
        const x = safeValues.length === 1
            ? (left + right) / 2
            : left + (index / (safeValues.length - 1)) * (right - left);
        const y = bottom - (value / max) * (bottom - top);

        return { x, y, value, label: labels[index] || '' };
    });
    const line = points.map(({ x, y }) => `${x},${y}`).join(' ');
    const area = `${left},${bottom} ${line} ${right},${bottom}`;

    return (
        <div className="hub-chart-wrap">
            <div className="hub-chart-summary">
                <span className="hub-chart-total">{formatCurrency(safeValues.reduce((sum, value) => sum + value, 0))}</span>
                <span className="hub-chart-hint">revenue over the last 7 days</span>
            </div>
            <svg className="hub-chart" viewBox={`0 0 ${width} ${height}`} role="img" aria-label="Sales revenue for the last seven days">
                <defs>
                    <linearGradient id="sales-area" x1="0" x2="0" y1="0" y2="1">
                        <stop offset="0%" stopColor="var(--hub-chart-fill)" stopOpacity=".2" />
                        <stop offset="100%" stopColor="var(--hub-chart-fill)" stopOpacity="0" />
                    </linearGradient>
                </defs>
                {[top, top + (bottom - top) / 3, top + ((bottom - top) * 2) / 3, bottom].map((y) => (
                    <line key={y} className="hub-chart-grid" x1={left} x2={right} y1={y} y2={y} />
                ))}
                <polygon className="hub-chart-area" points={area} />
                <polyline className="hub-chart-line" points={line} />
                {points.map(({ x, y, label, value }, index) => (
                    <g key={`${label}-${index}`} style={{ animationDelay: `${index * 75}ms` }}>
                        <circle className="hub-chart-point" cx={x} cy={y} r={index === points.length - 1 ? 5 : 3.5}>
                            <title>{`${label}: ${formatCurrency(value)}`}</title>
                        </circle>
                        <text className="hub-chart-label" textAnchor="middle" x={x} y="205">
                            {(label.match(/^[A-Za-z]+/) || [label])[0].slice(0, 3)}
                        </text>
                    </g>
                ))}
            </svg>
        </div>
    );
}

function StockAlerts({ products }) {
    return (
        <section className="hub-panel">
            <div className="hub-panel-header">
                <div>
                    <div className="hub-panel-title"><Package size={16} /> Stock watch</div>
                    <div className="hub-panel-subtitle">Products that need attention</div>
                </div>
                <a className="hub-panel-action" href="/inventory">Inventory <ArrowRight size={13} /></a>
            </div>
            {products.length === 0 ? (
                <div className="hub-empty-state">Everything is stocked and ready to sell.</div>
            ) : (
                <div className="hub-alert-list">
                    {products.map((product) => (
                        <div className="hub-alert-row" key={product.id}>
                            <span className={`hub-alert-dot${product.currentStock === 0 ? ' out' : ''}`} />
                            <span className="hub-alert-copy">
                                <span className="hub-alert-name">{product.name}</span>
                                <span className="hub-alert-meta">{product.brand || 'Unbranded'} · {product.quality}</span>
                            </span>
                            <span className={`hub-stock-pill${product.currentStock === 0 ? ' out' : ''}`}>
                                {product.currentStock === 0 ? 'OUT' : `${product.currentStock} left`}
                            </span>
                        </div>
                    ))}
                </div>
            )}
        </section>
    );
}

function RecentInflows({ inflows }) {
    return (
        <section className="hub-panel">
            <div className="hub-panel-header">
                <div>
                    <div className="hub-panel-title"><PackagePlus size={16} /> Recent stock in</div>
                    <div className="hub-panel-subtitle">Latest inventory arrivals</div>
                </div>
                <a className="hub-panel-action" href="/inventory/bulk-stock">Add stock <ArrowRight size={13} /></a>
            </div>
            {inflows.length === 0 ? (
                <div className="hub-empty-state">No stock has been added yet.</div>
            ) : (
                <div className="hub-inflow-list">
                    {inflows.map((inflow, index) => (
                        <div className="hub-inflow-row" key={`${inflow.productName}-${inflow.createdAt}-${index}`}>
                            <span className="hub-product-icon"><ArrowDownToLine size={15} /></span>
                            <span className="hub-inflow-copy">
                                <span className="hub-inflow-name">{inflow.productName}</span>
                                <span className="hub-inflow-meta">{inflow.supplier || inflow.brand || 'Supplier'} · {inflow.createdAt}</span>
                            </span>
                            <span className="hub-stock-pill">+{inflow.quantity}</span>
                        </div>
                    ))}
                </div>
            )}
        </section>
    );
}

function RecentSales({ sales }) {
    return (
        <section className="hub-panel">
            <div className="hub-panel-header">
                <div>
                    <div className="hub-panel-title"><ShoppingBag size={16} /> Recent sales</div>
                    <div className="hub-panel-subtitle">The latest transactions from your shop</div>
                </div>
                <a className="hub-panel-action" href="/sales/history">View history <ArrowRight size={13} /></a>
            </div>
            {sales.length === 0 ? (
                <div className="hub-empty-state">Your sales will appear here as soon as you make one.</div>
            ) : (
                <div className="hub-table-scroll">
                    <table className="hub-sales-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Buyer</th>
                                <th>When</th>
                                <th>Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            {sales.map((sale, index) => (
                                <tr key={`${sale.productName}-${sale.createdAt}-${index}`}>
                                    <td>
                                        <span className="hub-product-cell">
                                            <span className="hub-product-icon"><Smartphone size={15} /></span>
                                            <span>
                                                <span className="hub-product-name">{sale.productName} × {sale.quantity}</span>
                                                <span className="hub-product-quality">{sale.quality || 'Product'}</span>
                                            </span>
                                        </span>
                                    </td>
                                    <td>{sale.customerName || 'Walk-in'}</td>
                                    <td>{sale.createdAt}</td>
                                    <td className="hub-amount">{formatCurrency(sale.totalAmount)}</td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
            )}
        </section>
    );
}

function PaymentMix({ payments }) {
    const methods = [
        { label: 'Cash', color: 'var(--hub-payment-cash)', value: Number(payments.Cash) || 0 },
        { label: 'Transfer', color: 'var(--hub-payment-transfer)', value: Number(payments.Transfer) || 0 },
        { label: 'POS terminal', color: 'var(--hub-payment-pos)', value: Number(payments.POS) || 0 },
    ];
    const total = methods.reduce((sum, method) => sum + method.value, 0);
    let offset = 0;
    const gradient = total === 0
        ? 'var(--hub-donut-empty) 0deg 360deg'
        : methods.map((method) => {
            const start = offset;
            offset += (method.value / total) * 360;

            return `${method.color} ${start}deg ${offset}deg`;
        }).join(', ');

    return (
        <section className="hub-panel">
            <div className="hub-panel-header">
                <div>
                    <div className="hub-panel-title"><CreditCard size={16} /> Payment mix</div>
                    <div className="hub-panel-subtitle">Revenue by payment type this month</div>
                </div>
            </div>
            <div className="hub-payment-body">
                <div className="hub-donut" style={{ background: `conic-gradient(${gradient})` }}>
                    <div className="hub-donut-hole">
                        <span className="hub-donut-total">{formatCompactCurrency(total)}</span>
                        <span className="hub-donut-caption">this month</span>
                    </div>
                </div>
                <div className="hub-legend">
                    {methods.map((method) => (
                        <div className="hub-legend-row" key={method.label}>
                            <span className="hub-legend-label">
                                <span className="hub-legend-dot" style={{ background: method.color }} />
                                {method.label}
                            </span>
                            <span className="hub-legend-value">{formatCompactCurrency(method.value)}</span>
                        </div>
                    ))}
                </div>
            </div>
        </section>
    );
}

function RepairPipeline({ statuses }) {
    const items = [
        { label: 'Received', color: 'amber', value: Number(statuses.Received) || 0 },
        { label: 'In progress', color: 'blue', value: Number(statuses['In-Progress']) || 0 },
        { label: 'Ready for pickup', color: '', value: Number(statuses.Ready) || 0 },
        { label: 'Delivered', color: 'slate', value: Number(statuses.Delivered) || 0 },
    ];
    const max = Math.max(...items.map((item) => item.value), 1);

    return (
        <section className="hub-panel">
            <div className="hub-panel-header">
                <div>
                    <div className="hub-panel-title"><Wrench size={16} /> Repair pipeline</div>
                    <div className="hub-panel-subtitle">Current repair job statuses</div>
                </div>
                <a className="hub-panel-action" href="/repairs">Open repairs <ArrowRight size={13} /></a>
            </div>
            <div className="hub-repair-list">
                {items.map((item) => (
                    <div className="hub-repair-row" key={item.label}>
                        <span className="hub-repair-label">{item.label}</span>
                        <span className="hub-repair-count">{item.value}</span>
                        <span className="hub-repair-track">
                            <span className={`hub-repair-fill ${item.color}`} style={{ width: `${(item.value / max) * 100}%` }} />
                        </span>
                    </div>
                ))}
            </div>
        </section>
    );
}

export default function Dashboard({
    auth,
    csrfToken,
    flash,
    canViewFinancials,
    todayRevenue,
    todayTxnCount,
    monthRevenue,
    totalProductsCount,
    totalStockUnits,
    totalSellingValue,
    totalDebt,
    lowStockProducts,
    outOfStockCount,
    recentSales,
    recentInflows,
    chartLabels,
    chartValues,
    paymentMethodsData,
    repairStatusData,
}) {
    const [sidebarOpen, setSidebarOpen] = useState(false);
    const user = auth?.user;
    const closeSidebar = () => setSidebarOpen(false);
    const date = new Intl.DateTimeFormat('en-NG', {
        weekday: 'short',
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    }).format(new Date());

    return (
        <div className="hub-shell">
            <Head title="Overview" />
            <Sidebar user={user} csrfToken={csrfToken} isOpen={sidebarOpen} onNavigate={closeSidebar} />
            <main className="hub-main">
                <header className="hub-topbar">
                    <div className="hub-topbar-left">
                        <button
                            type="button"
                            className="hub-mobile-menu"
                            aria-label={sidebarOpen ? 'Close menu' : 'Open menu'}
                            aria-expanded={sidebarOpen}
                            onClick={() => setSidebarOpen((open) => !open)}
                        >
                            {sidebarOpen ? <X size={18} /> : <Menu size={18} />}
                        </button>
                        <span className="hub-breadcrumb">Workspace <span aria-hidden="true">/</span> <strong>Overview</strong></span>
                    </div>
                    <div className="hub-topbar-right">
                        <span className="hub-date">{date}</span>
                        <a className="hub-primary-button" href="/sales/pos"><ShoppingBag size={15} /> New sale</a>
                    </div>
                </header>

                <div className="hub-content">
                    {flash?.success && <div className="hub-flash"><Activity size={16} /> {flash.success}</div>}
                    {flash?.error && <div className="hub-flash error"><Activity size={16} /> {flash.error}</div>}

                    <div className="hub-page-heading">
                        <div>
                            <div className="hub-eyebrow"><span className="hub-eyebrow-dot" /> Shop overview</div>
                            <h1>{getGreeting()}, {user?.full_name?.split(' ')[0] || 'there'} <span aria-hidden="true">✦</span></h1>
                            <p>Here’s what’s happening at your shop today.</p>
                        </div>
                        <a className="hub-primary-button" href="/inventory/bulk-stock"><PackagePlus size={15} /> Receive stock</a>
                    </div>

                    {canViewFinancials && (
                        <div className="hub-stats-grid">
                            <StatCard
                                label="Today's revenue"
                                value={todayRevenue}
                                detail={<><strong>{todayTxnCount} sales</strong> recorded today</>}
                                icon={Banknote}
                                tone=""
                                href="/sales/history"
                            />
                            <StatCard
                                label="Monthly revenue"
                                value={monthRevenue}
                                detail={<><strong>{totalProductsCount}</strong> products in your catalogue</>}
                                icon={ChartNoAxesCombined}
                                tone="blue"
                                href="/reports/closing"
                            />
                            <StatCard
                                label="Inventory retail value"
                                value={totalSellingValue}
                                detail={<><strong>{Number(totalStockUnits).toLocaleString()}</strong> units on hand</>}
                                icon={Boxes}
                                tone="amber"
                                href="/inventory"
                            />
                            <StatCard
                                label="Customer balances"
                                value={totalDebt}
                                detail={<><strong>{outOfStockCount} out of stock</strong> products</>}
                                icon={BriefcaseBusiness}
                                tone="rose"
                                href="/customers"
                            />
                        </div>
                    )}

                    <div className={`hub-overview-grid${canViewFinancials ? '' : ' hub-operational-grid'}`}>
                        {canViewFinancials && (
                            <section className="hub-panel">
                                <div className="hub-panel-header">
                                    <div>
                                        <div className="hub-panel-title"><Gauge size={16} /> Sales performance</div>
                                        <div className="hub-panel-subtitle">A closer look at your revenue this week</div>
                                    </div>
                                    <a className="hub-panel-action" href="/sales/history">All sales <ArrowRight size={13} /></a>
                                </div>
                                <SalesChart labels={chartLabels} values={chartValues} />
                            </section>
                        )}

                        <div className="hub-side-stack">
                            <StockAlerts products={lowStockProducts} />
                            <RecentInflows inflows={recentInflows} />
                        </div>
                    </div>

                    {canViewFinancials && (
                        <div className="hub-activity-grid">
                            <RecentSales sales={recentSales} />
                            <PaymentMix payments={paymentMethodsData} />
                        </div>
                    )}

                    <RepairPipeline statuses={repairStatusData} />
                </div>
            </main>
        </div>
    );
}
