<!DOCTYPE html>
<html>
<head>
    <title>Computer Science Project</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="rubric">

    <div class="title">Computer Science Project</div>

    <form action="submit.php" method="POST">

        <div class="top-section">
            <div>
                <label>Group Members:</label>
                <input type="text" name="members">
            </div>

            <div>
                <label>Group Number:</label>
                <input type="text" name="group_number">
            </div>
        </div>

        <div class="project-section">
            <label>Project Title:</label>
            <input type="text" name="project_title">
        </div>

        <table>
            <tr>
                <th>Criteria</th>
                <th>Developing (0-10)</th>
                <th>Accomplished (11-15)</th>
            </tr>

            <tr>
                <td><b>Articulate requirements</b></td>
                <td><input type="number" min="0" max="10" name="dev_req" class="dev"></td>
                <td><input type="number" min="11" max="15" name="acc_req" class="acc"></td>
            </tr>

            <tr>
                <td><b>Choose appropriate tools and methods for each task</b></td>
                <td><input type="number" min="0" max="10" name="dev_tools" class="dev"></td>
                <td><input type="number" min="11" max="15" name="acc_tools" class="acc"></td>
            </tr>

            <tr>
                <td><b>Give clear and coherent oral presentation</b></td>
                <td><input type="number" min="0" max="10" name="dev_pres" class="dev"></td>
                <td><input type="number" min="11" max="15" name="acc_pres" class="acc"></td>
            </tr>

            <tr>
                <td><b>Functioned well as a team</b></td>
                <td><input type="number" min="0" max="10" name="dev_team" class="dev"></td>
                <td><input type="number" min="11" max="15" name="acc_team" class="acc"></td>
            </tr>

            <tr>
                <td colspan="2" class="total-text"><b>Total</b></td>
                <td><input type="text" id="total" name="total" readonly></td>
            </tr>
        </table>

        <div class="judge-section">
            <label>Judge's Name:</label>
            <input type="text" name="judge_name">
        </div>

        <div class="comment-section">
            <label>Comments:</label>
            <textarea name="comments"></textarea>
        </div>

        <button type="submit">Submit</button>

    </form>

</div>

<script src="script.js"></script>

</body>
</html>