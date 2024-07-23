@extends('layouts/layoutMaster')
@section('title', lang('SOTK Data'))


@section('vendor-style')
@endsection

@section('vendor-script')
@endsection

@section('page-style')
<style id = "myStyles">
  /*partial*/
[lcn='hr-team']>rect {
  fill: #FFCA28;
}

[lcn='sales-team']>rect {
  fill: #F57C00;
}

[lcn='top-management']>rect {
  fill: #f2f2f2;
}

[lcn='top-management']>text,
.assistant>text {
  fill: #aeaeae;
}

[lcn='top-management'] circle,
[lcn='assistant'] {
  fill: #aeaeae;
}

.assistant>rect {
  fill: #ffffff;
}

.assistant [data-ctrl-n-menu-id]>circle {
  fill: #aeaeae;
}

.it-team>rect {
  fill: #b4ffff;
}

.hr-team>rect {
  fill: #fff5d8;
}

.hr-team>text {
  fill: #ecaf00;
}

.hr-team>[data-ctrl-n-menu-id] line {
  stroke: #ecaf00;
}

.hr-team>g>.ripple {
  fill: #ecaf00;
}

.sales-team>rect {
  fill: #ffeedd;
}

.sales-team>text {
  fill: #F57C00;
}

.sales-team>[data-ctrl-n-menu-id] line {
  stroke: #F57C00;
}

.sales-team>g>.ripple {
  fill: #F57C00;
}
</style>
@endsection

@section('page-script')
<script src="{{ asset('assets/js/orgchart.js') }}"></script>
<script>
  //JavaScript
OrgChart.templates.ana.plus = '<circle cx="15" cy="15" r="15" fill="#ffffff" stroke="#aeaeae" stroke-width="1"></circle>'
    + '<text text-anchor="middle" style="font-size: 18px;cursor:pointer;" fill="#757575" x="15" y="22">{collapsed-children-count}</text>';

OrgChart.templates.itTemplate = Object.assign({}, OrgChart.templates.ana);
OrgChart.templates.itTemplate.nodeMenuButton = "";
OrgChart.templates.itTemplate.nodeCircleMenuButton = {
    radius: 18,
    x: 250,
    y: 60,
    color: '#fff',
    stroke: '#aeaeae'
};

OrgChart.templates.invisibleGroup.padding = [20, 0, 0, 0];

var chart = new OrgChart(document.getElementById("tree"), {
    mouseScrool: OrgChart.action.ctrlZoom,
    template: "ana",
    enableSearch: false,
    enableDragDrop: true,
    assistantSeparation: 170,
    nodeCircleMenu: {
        details: {
            icon: OrgChart.icon.details(24, 24, '#aeaeae'),
            text: "Details",
            color: "white"
        },
        edit: {
            icon: OrgChart.icon.edit(24, 24, '#aeaeae'),
            text: "Edit node",
            color: "white"
        },
        add: {
            icon: OrgChart.icon.add(24, 24, '#aeaeae'),
            text: "Add node",
            color: "white"
        },
        remove: {
            icon: OrgChart.icon.remove(24, 24, '#aeaeae'),
            text: "Remove node",
            color: '#fff',
        },
        addLink: {
            icon: OrgChart.icon.link(24, 24, '#aeaeae'),
            text: "Add C link(drag and drop)",
            color: '#fff',
            draggable: true
        }
    },
    menu: {
        pdfPreview: {
            text: "Export to PDF",
            icon: OrgChart.icon.pdf(24, 24, '#7A7A7A'),
            onClick: preview
        },
        csv: { text: "Save as CSV" }
    },
    nodeMenu: {
        details: { text: "Details" },
        edit: { text: "Edit" },
        add: { text: "Add" },
        remove: { text: "Remove" }
    },
    align: OrgChart.ORIENTATION,
    toolbar: {
        fullScreen: true,
        zoom: true,
        fit: true,
        expandAll: true
    },
    nodeBinding: {
        field_0: "name",
        field_1: "title",
        img_0: "img"
    },
    tags: {
        "top-management": {
            template: "invisibleGroup",
            subTreeConfig: {
                orientation: OrgChart.orientation.bottom,
                collapse: {
                    level: 1
                }
            }
        },
        "it-team": {
            subTreeConfig: {
                layout: OrgChart.mixed,
                collapse: {
                    level: 1
                }
            },
        },
        "hr-team": {
            subTreeConfig: {
                layout: OrgChart.treeRightOffset,
                collapse: {
                    level: 1
                }
            },
        },
        "sales-team": {
            subTreeConfig: {
                layout: OrgChart.treeLeftOffset,
                collapse: {
                    level: 1
                }
            },
        },
        "seo-menu": {
            nodeMenu: {
                addSharholder: { text: "Add new sharholder", icon: OrgChart.icon.add(24, 24, "#7A7A7A"), onClick: addSharholder },
                addDepartment: { text: "Add new department", icon: OrgChart.icon.add(24, 24, "#7A7A7A"), onClick: addDepartment },
                addAssistant: { text: "Add new assitsant", icon: OrgChart.icon.add(24, 24, "#7A7A7A"), onClick: addAssistant },
                edit: { text: "Edit" },
                details: { text: "Details" },
            }
        },
        "menu-without-add": {
            nodeMenu: {
                details: { text: "Details" },
                edit: { text: "Edit" },
                remove: { text: "Remove" }
            }
        },
        "department": {
            template: "group",
            nodeMenu: {
                addManager: { text: "Add new manager", icon: OrgChart.icon.add(24, 24, "#7A7A7A"), onClick: addManager },
                remove: { text: "Remove department" },
                edit: { text: "Edit department" },
                nodePdfPreview: { text: "Export department to PDF", icon: OrgChart.icon.pdf(24, 24, "#7A7A7A"), onClick: nodePdfPreview }
            }
        },
        "it-team-member": {
            template: "itTemplate",
        }
    },
    clinks: [
        { from: 11, to: 18 }
    ],
    dottedLines: [
        { from: 5, to: 1 },
    ],
});

chart.nodeCircleMenuUI.on('click', function (sender, args) {
    switch (args.menuItem.text) {
        case "Details": chart.editUI.show(args.nodeId, true);
            break;
        case "Add node": {
            var id = chart.generateId();
            chart.addNode({ id: id, pid: args.nodeId, tags: ["it-team-member"] });
        }
            break;
        case "Edit node": chart.editUI.show(args.nodeId);
            break;
        case "Remove node": chart.removeNode(args.nodeId);
            break;
        default:
    };
});

chart.nodeCircleMenuUI.on('drop', function (sender, args) {
    chart.addClink(args.from, args.to).draw(OrgChart.action.update);
});

chart.on("added", function (sender, id) {
    sender.editUI.show(id);
});

chart.on('drop', function (sender, draggedNodeId, droppedNodeId) {
    var draggedNode = sender.getNode(draggedNodeId);
    var droppedNode = sender.getNode(droppedNodeId);
    if (droppedNode != undefined) {
        if (droppedNode.tags.indexOf("department") != -1 && draggedNode.tags.indexOf("department") == -1) {
            var draggedNodeData = sender.get(draggedNode.id);
            draggedNodeData.pid = null;
            draggedNodeData.stpid = droppedNode.id;
            sender.updateNode(draggedNodeData);
            return false;
        }
    }

});


chart.on('exportstart', function (sender, args) {
    args.styles = document.getElementById('myStyles').outerHTML;
});

chart.load([
    { id: "top-management", tags: ["top-management"] },
    { id: "hr-team", pid: "top-management", tags: ["hr-team", "department"], name: "HR department" },
    { id: "it-team", pid: "top-management", tags: ["it-team", "department"], name: "IT department" },
    { id: "sales-team", pid: "top-management", tags: ["sales-team", "department"], name: "Sales department" },

    { id: 1, stpid: "top-management", name: "Jamhari", title: "Rektor", img: "https://uiii.ac.id/assets/images/lecturers/web3.jpg", tags: ["seo-menu"] },
    { id: 2, pid: 1, name: "", title: "Majelis Wali Amanat", img: "https://cdn.pixabay.com/photo/2015/10/05/22/37/blank-profile-picture-973460_1280.png", tags: ["menu-without-add"] },

    { id: 4, stpid: "hr-team", name: "Jordan Harris", title: "HR Manager", img: "https://cdn.balkan.app/shared/4.jpg" },
    { id: 5, pid: 4, name: "Emerson Adams", title: "Senior HR", img: "https://cdn.balkan.app/shared/5.jpg" },
    { id: 6, pid: 4, name: "Kai Morgan", title: "Junior HR", img: "https://cdn.balkan.app/shared/6.jpg" },

    { id: 7, stpid: "it-team", name: "Cory Robbins", tags: ["it-team-member"], title: "Core Team Lead", img: "https://cdn.balkan.app/shared/7.jpg" },
    { id: 8, pid: 7, name: "Billie Roach", tags: ["it-team-member"], title: "Backend Senior Developer", img: "https://cdn.balkan.app/shared/8.jpg" },
    { id: 9, pid: 7, name: "Maddox Hood", tags: ["it-team-member"], title: "C# Developer", img: "https://cdn.balkan.app/shared/9.jpg" },
    { id: 10, pid: 7, name: "Sam Tyson", tags: ["it-team-member"], title: "Backend Junior Developer", img: "https://cdn.balkan.app/shared/10.jpg" },

    { id: 11, stpid: "it-team", name: "Lynn Fleming", tags: ["it-team-member"], title: "UI Team Lead", img: "https://cdn.balkan.app/shared/11.jpg" },
    { id: 12, pid: 11, name: "Jo Baker", tags: ["it-team-member"], title: "JS Developer", img: "https://cdn.balkan.app/shared/12.jpg" },
    { id: 13, pid: 11, name: "Emerson Lewis", tags: ["it-team-member"], title: "Graphic Designer", img: "https://cdn.balkan.app/shared/13.jpg" },
    { id: 14, pid: 11, name: "Haiden Atkinson", tags: ["it-team-member"], title: "UX Expert", img: "https://cdn.balkan.app/shared/14.jpg" },

    { id: 15, stpid: "sales-team", name: "Tyler Chavez", title: "Sales Manager", img: "https://cdn.balkan.app/shared/15.jpg" },
    { id: 16, pid: 15, name: "Raylee Allen", title: "Sales", img: "https://cdn.balkan.app/shared/16.jpg" },
    { id: 17, pid: 15, name: "Kris Horne", title: "Sales Guru", img: "https://cdn.balkan.app/shared/8.jpg" },
]);

function preview() {
    OrgChart.pdfPrevUI.show(chart, {
        format: 'A4'
    });
}

function nodePdfPreview(nodeId) {
    OrgChart.pdfPrevUI.show(chart, {
        format: 'A4',
        nodeId: nodeId
    });
}

function addSharholder(nodeId) {
    chart.addNode({ id: OrgChart.randomId(), pid: nodeId, tags: ["menu-without-add"] });
}

function addAssistant(nodeId) {
    var node = chart.getNode(nodeId);
    var data = { id: OrgChart.randomId(), pid: node.stParent.id, tags: ["assistant"] };
    chart.addNode(data);
}


function addDepartment(nodeId) {
    var node = chart.getNode(nodeId);
    var data = { id: OrgChart.randomId(), pid: node.stParent.id, tags: ["department"] };
    chart.addNode(data);
}

function addManager(nodeId) {
    chart.addNode({ id: OrgChart.randomId(), stpid: nodeId });
}
</script>
@endsection

@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style">
    <li class="breadcrumb-item">
      <a href="{{ route('home') }}">{{ lang('Home') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="javascript:void(0);">{{ lang('Organizational Structure') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="{{ route('organizational-structure.data-sotk.index') }}">{{ lang('SOTK Data') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Chart') }}</li>
  </ol>
</nav>

<div id="tree"></div>
@endsection
