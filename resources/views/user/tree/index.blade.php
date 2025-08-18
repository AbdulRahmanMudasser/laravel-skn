@extends('layouts.user')

@section('content')
    <script src="https://d3js.org/d3.v7.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>

    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3a0ca3;
            --accent-color: #4cc9f0;
            --text-dark: #2b2d42;
            --text-light: #8d99ae;
            --bg-light: #f8f9fa;
            --card-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        /* Breadcrumb Styles */
        .breadcrumb {
            padding: 1rem 0;
            margin-bottom: 1.5rem;
        }

        .breadcrumb-nav {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
        }

        .breadcrumb-item {
            display: flex;
            align-items: center;
            font-size: 0.875rem;
            color: var(--text-light);
        }

        .breadcrumb-item.active {
            color: var(--primary-color);
            font-weight: 500;
        }

        .breadcrumb-item + .breadcrumb-item::before {
            content: "/";
            padding: 0 0.5rem;
            color: var(--text-light);
        }

        .breadcrumb-item a {
            color: var(--text-light);
            text-decoration: none;
            transition: var(--transition);
        }

        .breadcrumb-item a:hover {
            color: var(--primary-color);
        }

        /* Main Container */
        .dashboard-container {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background: var(--bg-light);
        }

        .main-content {
            flex-grow: 1;
            padding: 1rem;
        }

        @media (min-width: 768px) {
            .main-content {
                padding: 2rem;
            }
        }

        /* Header Styles */
        .header {
            display: flex;
            flex-direction: column;
            margin-bottom: 1.5rem;
        }

        @media (min-width: 768px) {
            .header {
                flex-direction: row;
                justify-content: space-between;
                align-items: center;
            }
        }

        .page-title h1 {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0 0 0.5rem 0;
            color: var(--text-dark);
        }

        .page-title p {
            margin: 0;
            color: var(--text-light);
            font-size: 0.875rem;
        }

        /* Tree Container */
        .tree-container {
            background: white;
            border-radius: 12px;
            box-shadow: var(--card-shadow);
            padding: 1rem;
            height: calc(100vh - 180px);
            min-height: 500px;
            overflow: auto;
            position: relative;
        }

        @media (max-width: 767px) {
            .tree-container {
                height: auto;
                min-height: 400px;
                padding: 0.75rem;
            }
        }

        /* Tree Controls */
        .tree-controls {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        @media (min-width: 768px) {
            .tree-controls {
                flex-direction: row;
                justify-content: space-between;
                align-items: center;
            }
        }

        .tree-actions button {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            font-size: 0.875rem;
            width: 100%;
            justify-content: center;
        }

        @media (min-width: 768px) {
            .tree-actions button {
                width: auto;
                padding: 0.75rem 1.5rem;
            }
        }

        .tree-actions button:hover {
            background: var(--secondary-color);
            transform: translateY(-1px);
        }

        .tree-actions button i {
            margin-right: 8px;
        }

        .zoom-controls {
            display: flex;
            gap: 0.5rem;
            justify-content: center;
        }

        @media (min-width: 768px) {
            .zoom-controls {
                justify-content: flex-end;
            }
        }

        .zoom-controls button {
            background: white;
            border: 1px solid #e9ecef;
            width: 36px;
            height: 36px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
        }

        .zoom-controls button:hover {
            background: #f8f9fa;
            border-color: #dee2e6;
        }

        /* Tree Visualization */
        #tree-svg-container {
            width: 100%;
            height: 100%;
            min-height: 400px;
            overflow: visible;
        }

        .node circle {
            fill: white;
            stroke: var(--primary-color);
            stroke-width: 2px;
            cursor: pointer;
            transition: var(--transition);
        }

        .node circle:hover {
            fill: #e9f0ff;
            stroke-width: 3px;
        }

        .node text {
            font-size: 10px;
            font-weight: 500;
            fill: var(--text-dark);
            text-anchor: middle;
        }

        @media (min-width: 768px) {
            .node text {
                font-size: 12px;
            }
        }

        .node text.title {
            font-weight: 600;
            dominant-baseline: text-before-edge;
        }

        .node text.id {
            fill: var(--text-light);
            font-size: 8px;
            dominant-baseline: text-after-edge;
        }

        @media (min-width: 768px) {
            .node text.id {
                font-size: 10px;
            }
        }

        .link {
            fill: none;
            stroke: #dee2e6;
            stroke-width: 1.5px;
            transition: var(--transition);
        }

        .node:hover~.link {
            stroke: var(--accent-color);
        }

        /* Node Info Panel */
        .node-info {
            position: fixed;
            bottom: 1rem;
            left: 1rem;
            right: 1rem;
            background: white;
            border-radius: 8px;
            box-shadow: var(--card-shadow);
            padding: 1rem;
            opacity: 0;
            transform: translateY(20px);
            transition: var(--transition);
            pointer-events: none;
            z-index: 10;
            max-height: 50vh;
            overflow-y: auto;
        }

        @media (min-width: 768px) {
            .node-info {
                position: absolute;
                bottom: auto;
                right: 2rem;
                top: 2rem;
                left: auto;
                width: 280px;
                max-height: none;
            }
        }

        .node-info.visible {
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }

        .node-info h3 {
            margin: 0 0 0.5rem;
            font-size: 1rem;
            color: var(--text-dark);
        }

        .node-info p {
            margin: 0 0 1rem;
            color: var(--text-light);
            font-size: 0.875rem;
        }

        .info-row {
            display: flex;
            margin-bottom: 0.75rem;
            font-size: 0.8125rem;
        }

        .info-label {
            color: var(--text-light);
            min-width: 80px;
        }

        .info-value {
            color: var(--text-dark);
            font-weight: 500;
        }

        .node-info button {
            width: 100%;
            margin-top: 1rem;
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 0.5rem;
            border-radius: 6px;
            font-size: 0.8125rem;
            cursor: pointer;
            transition: var(--transition);
        }

        .node-info button:hover {
            background: var(--secondary-color);
        }

        /* Tooltip */
        .tooltip {
            position: absolute;
            padding: 6px 10px;
            background: rgba(0, 0, 0, 0.7);
            color: white;
            border-radius: 4px;
            font-size: 12px;
            pointer-events: none;
            opacity: 0;
            transition: opacity 0.2s;
            max-width: 200px;
            word-wrap: break-word;
        }

        /* Mobile Controls */
        .mobile-controls {
            position: fixed;
            bottom: 1rem;
            right: 1rem;
            display: flex;
            gap: 0.5rem;
            z-index: 5;
        }

        @media (min-width: 768px) {
            .mobile-controls {
                display: none;
            }
        }

        .mobile-controls button {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: var(--primary-color);
            color: white;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            cursor: pointer;
        }

        .mobile-controls button i {
            width: 20px;
            height: 20px;
        }
    </style>

    <div class="dashboard-container">
        <div class="main-content">
            <!-- Breadcrumb Navigation -->
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <ol class="breadcrumb-nav">
                    <li class="breadcrumb-item">
                        <a href="{{ route('user.dashboard') }}">
                            <i data-feather="home" width="14" height="14"></i>
                            <span style="margin-left: 6px;">Dashboard</span>
                        </a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('tree.view', ['id' => Auth::user()->id]) }}">Network Tree</a>
                    </li>
                    <li class="breadcrumb-item active">
                        My Downline
                    </li>
                </ol>
            </nav>

            <div class="header">
                <div class="page-title">
                    <h1>Referral Network Tree</h1>
                    <p>Visualize and manage your downline network structure</p>
                </div>
            </div>

            <div class="tree-container">
                <div class="tree-controls">
                    <div class="tree-actions">
                        <button id="expand-all">
                            <i data-feather="maximize-2"></i>
                            Expand All
                        </button>
                    </div>
                    <div class="zoom-controls">
                        <button id="zoom-in" title="Zoom In">
                            <i data-feather="plus"></i>
                        </button>
                        <button id="zoom-out" title="Zoom Out">
                            <i data-feather="minus"></i>
                        </button>
                        <button id="reset-zoom" title="Reset Zoom">
                            <i data-feather="refresh-ccw"></i>
                        </button>
                    </div>
                </div>

                <div id="tree-svg-container"></div>

                <div class="node-info" id="node-info">
                    <h3 id="node-name">User Name</h3>
                    <p id="node-position">Left Position</p>
                    <div class="info-row">
                        <span class="info-label">User ID:</span>
                        <span class="info-value" id="node-id">12345</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Join Date:</span>
                        <span class="info-value" id="node-date">2023-05-15</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Level:</span>
                        <span class="info-value" id="node-level">3</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Referrals:</span>
                        <span class="info-value" id="node-referrals">12</span>
                    </div>
                    <button id="view-profile">
                        View Full Profile
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Controls (visible only on small screens) -->
    <div class="mobile-controls">
        <button id="mobile-zoom-in" title="Zoom In">
            <i data-feather="plus"></i>
        </button>
        <button id="mobile-zoom-out" title="Zoom Out">
            <i data-feather="minus"></i>
        </button>
        <button id="mobile-reset" title="Reset View">
            <i data-feather="refresh-ccw"></i>
        </button>
    </div>

    <div class="tooltip" id="tooltip"></div>

   <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize feather icons
        feather.replace();

        // Sample data - in a real app, this would come from an API
        const data = @json($treeData);

        // Set up the SVG container
        const container = d3.select("#tree-svg-container");
        const width = container.node().getBoundingClientRect().width;
        const height = container.node().getBoundingClientRect().height;

        // Create the SVG
        const svg = container.append("svg")
            .attr("width", width)
            .attr("height", height);

        // Create a group for all tree elements that will be transformed during zoom
        const g = svg.append("g")
            .attr("transform", "translate(60,60)");

        // Set up zoom behavior
        const zoom = d3.zoom()
            .scaleExtent([0.5, 2])
            .on("zoom", (event) => {
                g.attr("transform", event.transform);
            });

        // Apply zoom to the SVG
        svg.call(zoom);

        // Create the tree layout
        const treeLayout = d3.tree().size([height - 120, width - 120]);

        // Convert the data to a hierarchy
        const root = d3.hierarchy(data);

        // Calculate the tree layout
        treeLayout(root);

        // Draw links between nodes
        g.selectAll('path.link')
            .data(root.links())
            .enter()
            .append('path')
            .attr('class', 'link')
            .attr('d', d3.linkHorizontal()
                .x(d => d.y)
                .y(d => d.x)
            );

        // Create node groups
        const node = g.selectAll("g.node")
            .data(root.descendants())
            .enter()
            .append("g")
            .attr("class", "node")
            .attr("transform", d => `translate(${d.y},${d.x})`)
            .on("mouseover", function(event, d) {
                // Show tooltip
                const tooltip = d3.select("#tooltip");
                tooltip.style("opacity", 1)
                    .html(`<strong>${d.data.name}</strong><br>ID: ${d.data.id}`)
                    .style("left", (event.pageX + 10) + "px")
                    .style("top", (event.pageY - 28) + "px");

                // Highlight node
                d3.select(this).select("circle")
                    .attr("fill", "#e9f0ff")
                    .attr("stroke-width", 3);

                // Show node info panel
                const infoPanel = d3.select("#node-info");
                infoPanel.select("#node-name").text(d.data.name);
                infoPanel.select("#node-position").text(d.data.position ? `${d.data.position} position` : "Root position");
                infoPanel.select("#node-id").text(d.data.id);
                infoPanel.select("#node-date").text(d.data.join_date || "N/A");
                infoPanel.select("#node-level").text(d.data.depth || "1");
                infoPanel.select("#node-referrals").text(d.data.children ? d.data.children.length : "0");
                infoPanel.classed("visible", true);
            })
            .on("mouseout", function() {
                // Hide tooltip
                d3.select("#tooltip").style("opacity", 0);

                // Reset node style
                d3.select(this).select("circle")
                    .attr("fill", "white")
                    .attr("stroke-width", 2);

                // Hide node info panel after delay if not hovering over it
                setTimeout(() => {
                    if (!d3.select("#node-info").node().matches(":hover")) {
                        d3.select("#node-info").classed("visible", false);
                    }
                }, 200);
            })
            .on("click", function(event, d) {
                // In a real app, this would fetch more data from the API
                console.log("Clicked on:", d.data.name, d.data.id);

                // Update the view profile button
                d3.select("#view-profile").on("click", function() {
                    window.location.href = `/user/profile/${d.data.id}`;
                });
            });

        // Add circles to nodes
        node.append("circle")
            .attr("r", 16)
            .attr("stroke", d => d.data.position === "left" ? "#4361ee" : "#4cc9f0");

        // Add text to nodes
        node.append("text")
            .attr("class", "title")
            .attr("dy", -30)
            .text(d => d.data.name.split(" ")[0]); // Show only first name on mobile

        node.append("text")
            .attr("class", "id")
            .attr("dy", 30)
            .text(d => `ID: ${d.data.id}`);

        // Keep info panel visible when hovering over it
        d3.select("#node-info")
            .on("mouseover", function() {
                d3.select(this).classed("visible", true);
            })
            .on("mouseout", function() {
                d3.select(this).classed("visible", false);
            });

        // Zoom controls
        d3.select("#zoom-in").on("click", function() {
            svg.transition().duration(300).call(zoom.scaleBy, 1.2);
        });

        d3.select("#zoom-out").on("click", function() {
            svg.transition().duration(300).call(zoom.scaleBy, 0.8);
        });

        d3.select("#reset-zoom").on("click", function() {
            svg.transition().duration(300).call(zoom.transform, d3.zoomIdentity);
        });

        // Mobile zoom controls
        d3.select("#mobile-zoom-in").on("click", function() {
            svg.transition().duration(300).call(zoom.scaleBy, 1.2);
        });

        d3.select("#mobile-zoom-out").on("click", function() {
            svg.transition().duration(300).call(zoom.scaleBy, 0.8);
        });

        d3.select("#mobile-reset").on("click", function() {
            svg.transition().duration(300).call(zoom.transform, d3.zoomIdentity);
        });

        // Expand all button
 d3.select("#expand-all").on("click", function() {
    // Show loading state
    const button = d3.select(this);
    button.html('<i data-feather="loader"></i> Loading...');
    feather.replace();

    // Get the current user ID from the route or data attribute
    const userId = @json(Auth::user()->id); // Or from your data object

    // Make API call to fetch full tree data
    fetch(`/api/tree/${userId}`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(fullData => {
            // Update the tree with the full data
            const newRoot = d3.hierarchy(fullData);
            treeLayout(newRoot);

            // Update the visualization
            updateTree(newRoot);

            // Reset button state
            button.html('<i data-feather="maximize-2"></i> Expand All');
            feather.replace();
        })
        .catch(error => {
            console.error('Error fetching tree data:', error);
            alert('Failed to load full tree data. Please try again.');

            // Reset button state
            button.html('<i data-feather="maximize-2"></i> Expand All');
            feather.replace();
        });
});

        // Handle window resize
        window.addEventListener('resize', function() {
            const newWidth = container.node().getBoundingClientRect().width;
            const newHeight = container.node().getBoundingClientRect().height;

            svg.attr("width", newWidth)
               .attr("height", newHeight);

            // Recalculate tree layout
            treeLayout.size([newHeight - 120, newWidth - 120]);
            treeLayout(root);

            // Update all elements
            g.selectAll('path.link')
                .data(root.links())
                .attr('d', d3.linkHorizontal()
                    .x(d => d.y)
                    .y(d => d.x)
                );

            g.selectAll("g.node")
                .attr("transform", d => `translate(${d.y},${d.x})`);
        });

        // Function to update the tree (would be used when new data is loaded)
        function updateTree(newRoot) {
            // Recalculate the layout
            treeLayout(newRoot);

            // Update the links
            const links = g.selectAll('path.link')
                .data(newRoot.links());

            links.exit().remove();

            links.enter()
                .append('path')
                .attr('class', 'link')
                .merge(links)
                .attr('d', d3.linkHorizontal()
                    .x(d => d.y)
                    .y(d => d.x)
                );

            // Update the nodes
            const nodes = g.selectAll('g.node')
                .data(newRoot.descendants());

            nodes.exit().remove();

            const newNodes = nodes.enter()
                .append('g')
                .attr('class', 'node')
                .attr('transform', d => `translate(${d.y},${d.x})`);

            // Add circles to new nodes
            newNodes.append('circle')
                .attr('r', 16)
                .attr('stroke', d => d.data.position === 'left' ? '#4361ee' : '#4cc9f0');

            // Add text to new nodes
            newNodes.append('text')
                .attr('class', 'title')
                .attr('dy', -30)
                .text(d => d.data.name.split(' ')[0]);

            newNodes.append('text')
                .attr('class', 'id')
                .attr('dy', 30)
                .text(d => `ID: ${d.data.id}`);

            // Merge new nodes with existing ones and update their positions
            nodes.merge(newNodes)
                .attr('transform', d => `translate(${d.y},${d.x})`);

            // Re-attach event handlers to all nodes
            g.selectAll('g.node')
                .on('mouseover', function(event, d) {
                    // Show tooltip
                    const tooltip = d3.select('#tooltip');
                    tooltip.style('opacity', 1)
                        .html(`<strong>${d.data.name}</strong><br>ID: ${d.data.id}`)
                        .style('left', (event.pageX + 10) + 'px')
                        .style('top', (event.pageY - 28) + 'px');

                    // Highlight node
                    d3.select(this).select('circle')
                        .attr('fill', '#e9f0ff')
                        .attr('stroke-width', 3);

                    // Show node info panel
                    const infoPanel = d3.select('#node-info');
                    infoPanel.select('#node-name').text(d.data.name);
                    infoPanel.select('#node-position').text(d.data.position ? `${d.data.position} position` : 'Root position');
                    infoPanel.select('#node-id').text(d.data.id);
                    infoPanel.select('#node-date').text(d.data.join_date || 'N/A');
                    infoPanel.select('#node-level').text(d.data.depth || '1');
                    infoPanel.select('#node-referrals').text(d.data.children ? d.data.children.length : '0');
                    infoPanel.classed('visible', true);
                })
                .on('mouseout', function() {
                    // Hide tooltip
                    d3.select('#tooltip').style('opacity', 0);

                    // Reset node style
                    d3.select(this).select('circle')
                        .attr('fill', 'white')
                        .attr('stroke-width', 2);

                    // Hide node info panel after delay if not hovering over it
                    setTimeout(() => {
                        if (!d3.select('#node-info').node().matches(':hover')) {
                            d3.select('#node-info').classed('visible', false);
                        }
                    }, 200);
                })
                .on('click', function(event, d) {
                    console.log('Clicked on:', d.data.name, d.data.id);
                    d3.select('#view-profile').on('click', function() {
                        window.location.href = `/user/profile/${d.data.id}`;
                    });
                });
        }
    });
</script>
@endsection
