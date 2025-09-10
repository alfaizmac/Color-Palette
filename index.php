<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LightShop Color Palette</title>
    <link rel="stylesheet" href="index.css">
</head>

<body>
    <div class="container">
        <header>
            <h1>LightShop Color Palette</h1>
            <p>Browse our collection of color gels organized by color family</p>
        </header>

        <div class="controls">
            <div class="color-filters">
                <div class="filter-btn color-swatch-filter active" data-filter="all" title="All Colors">
                    <div class="color-swatch all-colors">
                        <span>All</span>
                    </div>
                </div>
                <div class="filter-btn color-swatch-filter" data-filter="red" title="Reds">
                    <div class="color-swatch" style="background-color: #FF0000;"></div>
                </div>
                <div class="filter-btn color-swatch-filter" data-filter="red-violet" title="Red-Violet">
                    <div class="color-swatch" style="background-color: #C71585;"></div>
                </div>
                <div class="filter-btn color-swatch-filter" data-filter="violet" title="Violet">
                    <div class="color-swatch" style="background-color: #8A2BE2;"></div>
                </div>
                <div class="filter-btn color-swatch-filter" data-filter="blue-violet" title="Blue-Violet">
                    <div class="color-swatch" style="background-color: #4B0082;"></div>
                </div>
                <div class="filter-btn color-swatch-filter" data-filter="blue" title="Blue">
                    <div class="color-swatch" style="background-color: #0000FF;"></div>
                </div>
                <div class="filter-btn color-swatch-filter" data-filter="blue-green" title="Blue-Green">
                    <div class="color-swatch" style="background-color: #0096A7;"></div>
                </div>
                <div class="filter-btn color-swatch-filter" data-filter="green" title="Green">
                    <div class="color-swatch" style="background-color: #008000;"></div>
                </div>
                <div class="filter-btn color-swatch-filter" data-filter="yellow-green" title="Yellow-Green">
                    <div class="color-swatch" style="background-color: #9ACD32;"></div>
                </div>
                <div class="filter-btn color-swatch-filter" data-filter="yellow" title="Yellow">
                    <div class="color-swatch" style="background-color: #FFFF00;"></div>
                </div>
                <div class="filter-btn color-swatch-filter" data-filter="yellow-orange" title="Yellow-Orange">
                    <div class="color-swatch" style="background-color: #FFAE42;"></div>
                </div>
                <div class="filter-btn color-swatch-filter" data-filter="orange" title="Orange">
                    <div class="color-swatch" style="background-color: #FFA500;"></div>
                </div>
                <div class="filter-btn color-swatch-filter" data-filter="red-orange" title="Red-Orange">
                    <div class="color-swatch" style="background-color: #FF4500;"></div>
                </div>
                <div class="filter-btn color-swatch-filter" data-filter="neutral" title="Neutral">
                    <div class="color-swatch"
                        style="background: linear-gradient(45deg, #ccc 25%, #999 25%, #999 50%, #ccc 50%, #ccc 75%, #999 75%);">
                        <span>N</span>
                    </div>
                </div>
            </div>

            <select id="manufacturerFilter" class="filter-btn">
                <option value="all">All Manufacturers</option>
                <!-- Will be populated by JavaScript -->
            </select>
        </div>

        <div class="pagination-controls">
            <button id="prevPage" class="pagination-btn">Previous</button>
            <span id="pageInfo">Page 1 of 1</span>
            <button id="nextPage" class="pagination-btn">Next</button>
            <span>Show </span>
            <select id="itemsPerPage">
                <option value="20">20</option>
                <option value="50">50</option>
                <option value="100">100</option>
                <option value="200">200</option>
            </select>
            <span> items per page</span>
        </div>

        <div class="color-palette" id="colorPalette">
            <!-- Color cards will be generated here by JavaScript -->
        </div>

        <div class="pagination-controls">
            <button id="prevPageBottom" class="pagination-btn">Previous</button>
            <span id="pageInfoBottom">Page 1 of 1</span>
            <button id="nextPageBottom" class="pagination-btn">Next</button>
        </div>

        <footer>
            <p>LightShop Color Database &copy; 2023 | Colors organized by family and brightness</p>
        </footer>
    </div>

    <script src="index.js"></script>
</body>

</html>