<div class="text-center">
    <a href="{{ route('projectwise-investment-history', $row->project_id) }}" class="btn p-1 px-3 m-0 mt-2 expense-title-1 text-white fs-12 text-center" style="background-color: #7bbe62;">View All Investments</a><br>
    <a href="{{ route('project-roi-list', $row->project_id) }}" class="btn p-1 px-3 m-0 mt-2 expense-title-1 text-white fs-12 text-center" style="background-color: #108350;">View Daily ROI list</a>
</div>
