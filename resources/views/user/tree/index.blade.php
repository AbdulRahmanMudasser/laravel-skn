<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Binary Tree</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- D3.js CDN -->
  <script src="https://d3js.org/d3.v7.min.js"></script>

  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 0;
      background: #f4f4f4;
    }

    header {
      background: #2c3e50;
      color: white;
      padding: 1rem;
      text-align: center;
    }

    #tree-container {
      width: 100%;
      height: 100vh;
      overflow: auto;
    }

    .node circle {
      fill: #3498db;
      cursor: pointer;
    }

    .node text {
      font-size: 14px;
      fill: #333;
    }

    .link {
      fill: none;
      stroke: #ccc;
      stroke-width: 2px;
    }
  </style>
</head>
<body>
  <header>
    <h1>User Referral Binary Tree</h1>
  </header>

  <div id="tree-container"></div>

  <script>
    const data = {
      id: 2,
      name: "Normal User",
      children: [
        {
          id: 6,
          name: "school",
          position: "left"
        }
      ]
    };

    const width = 960;
    const height = 600;

    const svg = d3.select("#tree-container")
      .append("svg")
      .attr("width", width)
      .attr("height", height)
      .append("g")
      .attr("transform", "translate(40,40)");

    const treeLayout = d3.tree().size([width - 100, height - 100]);

    const root = d3.hierarchy(data);

    treeLayout(root);

    // Draw links
    svg.selectAll('path.link')
      .data(root.links())
      .enter()
      .append('path')
      .attr('class', 'link')
      .attr('d', d3.linkHorizontal()
        .x(d => d.y)
        .y(d => d.x)
      );

    // Draw nodes
    const node = svg.selectAll("g.node")
      .data(root.descendants())
      .enter()
      .append("g")
      .attr("class", "node")
      .attr("transform", d => `translate(${d.y},${d.x})`)
      .on("click", function (event, d) {
        alert("You clicked on: " + d.data.name + " (ID: " + d.data.id + ")");
        // You can later fetch more children from API here
      });

    node.append("circle")
      .attr("r", 25);

    node.append("text")
      .attr("dy", 5)
      .attr("x", d => d.children ? -30 : 30)
      .style("text-anchor", d => d.children ? "end" : "start")
      .text(d => d.data.name);
  </script>
</body>
</html>
