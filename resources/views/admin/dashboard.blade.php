@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')


    {{-- Grid Content --}}
    <main class="dashboard-content">
            {{-- Paste ONLY content from <header> to end of <main> --}}
    <header class="header">
        <div class="header-title">
            <h1>Admin Dashboard</h1>
            <p>Jun 1 - Aug 31, 2024 <span class="material-icons">expand_more</span></p>
        </div>
        <div class="header-stats">
            <div class="stat-item">
                <div class="value">7,052 <span class="badge">$22.5M</span></div>
                <div class="label">EOI Sent</div>
            </div>
            <div class="stat-item">
                <div class="value">34 <span class="badge">$5.9M</span></div>
                <div class="label">New Requests</div>
            </div>
        </div>
    </header>

        <div class="main-grid">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Borrowers by State</h2>
                    <span class="material-icons card-menu">more_horiz</span>
                </div>
                <div class="chart-container">
                    <div class="doughnut-chart">
                        <svg height="180" viewBox="0 0 36 36" width="180">
                            <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                fill="none" stroke="#E0E5EC" stroke-width="3"></path>
                            <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 15.9155 15.9155" fill="none" stroke="#ef4444"
                                stroke-dasharray="70, 100" stroke-width="3"></path>
                            <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831" fill="none" stroke="#f97316"
                                stroke-dasharray="35, 100" stroke-width="3" transform="rotate(126, 18, 18)"></path>
                            <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831" fill="none" stroke="#4ade80"
                                stroke-dasharray="30, 100" stroke-width="3" transform="rotate(220, 18, 18)"></path>
                        </svg>
                        <div class="doughnut-chart-text">
                            <div class="amount">$25.5M</div>
                            <div class="label">Total Amount</div>
                        </div>
                    </div>
                    <div class="legend">
                        <div class="legend-item">
                            <div class="legend-label">
                                <span class="legend-dot" style="background-color: #ef4444;"></span>
                                <span>OLD</span>
                            </div>
                            <span class="font-semibold">$18.6 M</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-label">
                                <span class="legend-dot" style="background-color: #f97316;"></span>
                                <span>SA</span>
                            </div>
                            <span class="font-semibold">$3.9 M</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-label">
                                <span class="legend-dot" style="background-color: #4ade80;"></span>
                                <span>WA</span>
                            </div>
                            <span class="font-semibold">$3.2 M</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-label">
                                <span class="legend-dot" style="background-color: #a3a3a3;"></span>
                                <span>VIC</span>
                            </div>
                            <span class="font-semibold">$0M</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Map Preview</h2>
                    <span class="material-icons card-menu">more_horiz</span>
                </div>
                <div class="map-container">
                    <img alt="Australia map preview" class="map-image"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuBwITA-yAvjKuVLcakMhCVVJzO0D5HnozdW2c7lsv9rIAZ8885Rc7qTfeagkK_FiNForQyvYgQv8ybnYEs30UbSIQmqCzW6H2D5s9RTH_Nz8nCNVkcdgPjduzAQZ8KSN_LrLdykYM2i2Oog_tq9UAIg4n4LuRWJGTDY5TcbDqFccAn50q8eR4yb4UXwuaNSjuZ9mZWDhPbNH8epY_skfBsSzdEvMDZ1WRbrNoeha9VdibtPbPuB2DsYf4sEAl-GdYKZSZM97Ww-EocN" />
                    <div class="map-tooltip">
                        <div class="amount">$3.2 M</div>
                        <div class="location">Western Australia</div>
                    </div>
                    <div class="map-controls">
                        <button class="p-1"><span class="material-icons">add</span></button>
                        <button class="p-1"><span class="material-icons">remove</span></button>
                    </div>
                    <div class="map-legend">
                        <div class="map-legend-item">
                            <span class="material-icons text-red-500">arrow_drop_down</span>
                            <span>&lt;60%</span>
                        </div>
                        <div class="map-legend-item">
                            <span class="material-icons text-orange-500">arrow_drop_down</span>
                            <span>&lt;40%</span>
                        </div>
                        <div class="map-legend-item">
                            <span class="material-icons text-green-500">arrow_drop_down</span>
                            <span>&lt;20%</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Details</h2>
                    <span class="material-icons card-menu">more_horiz</span>
                </div>
                <div class="details-grid">
                    <div class="details-item">
                        <div class="details-value">27.8K</div>
                        <div class="details-label">Opened Request</div>
                    </div>
                    <div class="details-item">
                        <div class="details-value">67%</div>
                        <div class="details-label">Engaged</div>
                    </div>
                    <div class="details-item">
                        <div class="details-value">24%</div>
                        <div class="details-label">EOI Sent</div>
                    </div>
                </div>
                <div class="funnel-chart-container">
                    <img alt="Funnel chart" class="funnel-chart"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuD1qP2Zbdr6u9_BC_5X7ffD0mKCDu4uyhrqorkJUGr6MdGL4-od1qhBsSKY1i23_HL2kzi8MXfcOx5RpH2fALU0UBIKorXT98eZBJTzBl3g5qKckXOz9dZRe-wJl78awqBLgkn4zod0F0Ejos_LxzWwJpgbiEfVoSQv_eEzVoMtM8Kc-VAc4-2WP6V3pAPDmxHKnzmpF8jOvCk4VPNtcKOQ8Ay1-B-tmJAQks4jWxMcKFrAVku83F3jIj31Xgf9VCHX_O1ttXf3KjZg" />
                    <div class="funnel-labels w-full" style="top: -2.5rem; padding: 0 1rem;">
                        <div class="funnel-label">
                            <div class="percent">8%</div>
                            <div class="value"></div>
                        </div>
                        <div class="funnel-label">
                            <div class="percent">32%</div>
                            <div class="value"></div>
                        </div>
                        <div class="funnel-label">
                            <div class="percent">60%</div>
                            <div class="value"></div>
                        </div>
                    </div>
                    <div class="funnel-labels w-full" style="bottom: -1rem; padding: 0 1rem;">
                        <div class="funnel-label">
                            <div class="percent">4%</div>
                            <div class="value"></div>
                        </div>
                        <div class="funnel-label">
                            <div class="percent">21%</div>
                            <div class="value"></div>
                        </div>
                        <div class="funnel-label">
                            <div class="percent">12%</div>
                            <div class="value"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">New Request Trend</h2>
                    <span class="material-icons card-menu">more_horiz</span>
                </div>
                <div class="new-request-trend-chart">
                    <img alt="New request trend chart" class="h-full w-full object-contain"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuDPh4JPZDo9uGOD56iVxjMGmmSI8ixT3_pHH0ZCePaQDJgLqGTla6j0ZfvzP5AtIZQ_jO-u9J2DZtSvPTxYdowSOmqeNyI_pcdIMqwyB2pU7sFQHoku-LVM_gemaoNttsBzD8BPJOSnO5L2k-35u3UFFjgBU5vDrPO7sftBqxe68rQxPQjX1LRCIJQETahty_F7YubjT4tkebwKJmDcBkrnP3isDxUPY9cAyIt-MLoMbuB1HQ05yZ2n3WOI5hwM4rri-ck4roXXtPMm" />
                    <div class="new-request-trend-chart-tooltip">
                        <span>37 </span>
                        <span class="text-green-400">+1.2%</span>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
