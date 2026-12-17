@props(['task_id', 'task_name', 'task_description', 'task_issue_date', 'user_name'])
<div class="pe-task">
  <h4>{{ $task_name }}</h4>
  <p>{{ $task_description }}</p>
  <div class="pe-task-user">
    <img src="{{ asset('./img/pfp.jpg') }}" alt="">
    <p>{{ $user_name }}</p>
  </div>
  <div class="pe-task-items">
    <p>{{ $task_issue_date }}</p>
    <div class="pe-task-moves">
      <form action="" class="pe-task-move back">
        @csrf
        <button type="submit">
          <i class="fa fa-circle-arrow-left"></i>
        </button>
      </form>
      
      <form action="" class="pe-task-move forward">
        @csrf
        <button type="submit">
          <i class="fa fa-circle-arrow-right"></i>
        </button>
      </form>
    </div>
  </div>
</div>