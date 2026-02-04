<!DOCTYPE html>
<html>
<head>
    <title>This PC</title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet"
     href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="window-header">

    <div class="title-area">
        <i class="fa-solid fa-desktop other-icon"></i>
        <span>This PC</span>
    </div>

    <div class="window-controls">
        <i class="fa-regular fa-window-minimize" onclick="minimizeWindow()"></i>
        <i class="fa-regular fa-window-maximize" onclick="toggleMaximize()"></i>
        <i class="fa-solid fa-xmark close" onclick="closeWindow()"></i>
    </div>

</div>

<div class="menu-bar">
    <span>File</span>
    <span>Computer</span>
    <span>View</span>
</div>

<div class="toolbar">

    <div class="tool-icons">
        <div class="tool-icons">
        <!-- CREATE FOLDER -->
           <i class="fa-solid fa-folder-plus" title="New Folder"onclick="createFolder()"></i>
           <i class="fa-solid fa-file-circle-plus" title="New File" onclick="createFile()"></i>
           <i class="fa-solid fa-upload" title="Upload" onclick="openFilePicker()"></i>
           <input type="file" id="fileInput" hidden onchange="uploadFile()">
           <i class="fa-solid fa-arrow-left" title="Back" onclick="goBack()"></i>

           
    </div>



    

</div>

<div class="nav-bar">

    <div class="nav-buttons">
        <i class="fa-solid fa-arrow-left" title="Back" onclick="goBack()"></i>
        <i class="fa-solid fa-arrow-right" onclick="goForward()"></i>
        <!-- <i class="fa-solid fa-arrow-up"></i> -->
    </div>

    <div class="address-bar">
        <i class="fa-solid fa-desktop"></i>
         <input type="text" id="pathBar" readonly>
    </div>

    <div class="search-bar">
    <input type="text" id="searchInput" placeholder="Search This PC" onkeyup="searchFiles()">
    <i class="fa-solid fa-magnifying-glass"></i>
</div>

</div>


<div class="app">

    <aside class="sidebar">

        <div class="section">

            <div class="section-header" onclick="toggleDropdown('quick')">
                <i class="fa-solid fa-chevron-down" id="icon-quick"></i>
                <span>Quick access</span>
            </div>

            <div class="section-content" id="quick">
                <div class="nav-item" onclick="openLocation('Desktop')">
                    <i class="fa-solid fa-desktop other-icon"></i> Desktop
                </div>     
                <div class="nav-item" onclick="openLocation('Downloads')"><i class="fa-solid fa-download other-icon"></i> Downloads</div>
                <div class="nav-item" onclick="openLocation('Documents')"><i class="fa-solid fa-file-lines other-icon"></i> Documents</div>
                <div class="nav-item" onclick="openLocation('Pictures')"><i class="fa-solid fa-image other-icon"></i> Pictures</div>

                <!-- <div class="nav-item"><i class="fa-solid fa-folder folder-icon"></i> htdocs</div>
                <div class="nav-item"><i class="fa-solid fa-folder folder-icon"></i> api</div>
                <div class="nav-item"><i class="fa-solid fa-folder folder-icon"></i> node</div> -->
            </div>
        </div>

        <!-- THIS PC -->
        <div class="section">

            <!-- <div class="section-header" onclick="openLocation('')">
                <i class="fa-solid fa-chevron-down" id="icon-thispc"></i>
                <span>This PC</span>
            </div> -->

            <div class="section-content" id="thispc">
                 <div class="nav-item active" onclick="showThisPC()">
                     <i class="fa-solid fa-computer other-icon"></i> This PC
                 </div>
                <div class="nav-item" onclick="openLocation('Object')"><i class="fa-solid fa-cube other-icon"></i> 3D Objects</div>
                <div class="nav-item" onclick="openLocation('Desktop')"><i class="fa-solid fa-desktop other-icon"></i> Desktop</div>
                <div class="nav-item" onclick="openLocation('Documents')"><i class="fa-solid fa-file-lines other-icon"></i> Documents</div>
                <div class="nav-item" onclick="openLocation('Downloads')"><i class="fa-solid fa-download other-icon"></i> Downloads</div>
                <div class="nav-item" onclick="openLocation('Music')"><i class="fa-solid fa-music other-icon"></i> Music</div>
                <div class="nav-item" onclick="openLocation('Pictures')"><i class="fa-solid fa-image other-icon"></i> Pictures</div>
                <div class="nav-item" onclick="openLocation('Videos')"><i class="fa-solid fa-video other-icon"></i> Videos</div>

                <!-- <div class="nav-item"><i class="fa-solid fa-hard-drive"></i> Local Disk (C:)</div>
                <div class="nav-item"><i class="fa-solid fa-hard-drive"></i> Local Disk (D:)</div>
                <div class="nav-item"><i class="fa-solid fa-hard-drive"></i> Local Disk (E:)</div> -->
            </div>
        </div>

        <div class="section">
            <div class="nav-item">
                <i class="fa-solid fa-network-wired other-icon"></i> Network
            </div>
        </div>

    </aside>

<div class="content" id="contentArea">
    <!-- Dynamic content will load here -->
</div>


<script src="assets/script.js"></script>

</body>
</html>
