<div class="tab-pane fade" id="attendance" role="tabpanel" aria-labelledby="attendance-tab">
    <div class="row mb-4">
        <div class="col-12 col-lg-6">
            <div class="sectionS1">
                <div class="flex align between mb-3">
                    <div class='purchasesContent flex align gap-5'>
                        <h3>Attendance Summary</h3>
                    </div>
                    <div style="width: 145px">
                        <div class="inputS1 noHeight">
                            <img src="/hrm/src/icons/date.svg" class="iconImg" />
                            <input type="text" value="" placeholder="Jan 2023" name="datepicker" class="datePickerBasic" autocomplete="off" style="height: 35px">
                        </div>
                    </div>
                </div>
                <div class="salesPurchasesWrapper">
                    <canvas id="attendanceSummary" style='width: 100%; height: 200px'></canvas>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-6">
            <div class='sectionS1 mb-4'>
                <div class='headerTitle'>Delays</div>
                <div class='attendanceCard flex'>
                    <div class='content'>
                        <div class='number'>00 </div>
                        <div class='description'>0-15 MIN</div>
                    </div>
                    <div class='content'>
                        <div class='number'>02</div>
                        <div class='description'>16-30 MIN</div>
                    </div>
                    <div class='content'>
                        <div class='number'>02</div>
                        <div class='description'>31-60 MIN</div>
                    </div>
                    <div class='content'>
                        <div class='number'>02</div>
                        <div class='description'>61-... MIN</div>
                    </div>
                </div>
            </div>
            <div class='sectionS1 mb-4'>
                <div class='headerTitle'>Attendance Overtime</div>
                <div class='attendanceCard flex'>
                    <div class='content'>
                        <div class='number'>00 </div>
                        <div class='description'>0-15 MIN</div>
                    </div>
                    <div class='content'>
                        <div class='number'>02</div>
                        <div class='description'>16-30 MIN</div>
                    </div>
                    <div class='content'>
                        <div class='number'>02</div>
                        <div class='description'>31-60 MIN</div>
                    </div>
                    <div class='content'>
                        <div class='number'>02</div>
                        <div class='description'>61-... MIN</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class='sectionS2'>
        <div class="head withBorder flex align between">
            <h3 class='small'>Attendance History</h3>
            <div class='flex align gap-3'>
                <button class='buttonS2  withBorder'>
                    <img src="/hrm/src/icons/all/print.svg" class="iconImg" />
                    Print
                </button>
                <button class='buttonS2 withBorder'>
                    <img src="/hrm/src/icons/all/download.svg" class="iconImg" />
                    Export
                </button>
            </div>
        </div>
        <div class="" style="width: 145px; margin: 22px; margin-inline-start: auto">
            <div class="inputS1 noHeight">
                <img src="/hrm/src/icons/date.svg" class="iconImg" />
                <input type="text" value="" placeholder="07/2023" name="datepicker" class="datePickerMonth" autocomplete="off" style="height: 35px">
            </div>
        </div>

        <div class="tableS1 scroll">
            <table>
                <thead>
                    <tr>
                        <th>
                            Name
                        </th>
                        <th>01</th>
                        <th>02</th>
                        <th>03</th>
                        <th>04</th>
                        <th>05</th>
                        <th>06</th>
                        <th>07</th>
                        <th>08</th>
                        <th>09</th>
                        <th>10</th>
                        <th>11</th>
                        <th>12</th>
                        <th>13</th>
                        <th>14</th>
                        <th>15</th>
                        <th>16</th>
                        <th>17</th>
                        <th>18</th>
                        <th>19</th>
                        <th>20</th>
                        <th>21</th>
                        <th>22</th>
                        <th>23</th>
                        <th>24</th>
                        <th>25</th>
                        <th>26</th>
                        <th>27</th>
                        <th>28</th>
                        <th>29</th>
                        <th>30</th>
                        <th>31</th>
                    </tr>
                </thead>
                <tbody>
                    <tr data-row-key="' . $value . '" class="ant-table-row ant-table-row-level-0">
                        <td>Mariam osama</td>
                        <td>O</td>
                        <td>O</td>
                        <td>O</td>
                        <td>O</td>
                        <td>O</td>
                        <td>O</td>
                        <td>O</td>
                        <td>O</td>
                        <td>O</td>
                        <td>O</td>
                        <td>O</td>
                        <td>O</td>
                        <td>O</td>
                        <td>O</td>
                        <td>O</td>
                        <td>O</td>
                        <td>O</td>
                        <td>O</td>
                        <td>O</td>
                        <td>O</td>
                        <td>O</td>
                        <td>O</td>
                        <td>O</td>
                        <td>O</td>
                        <td>O</td>
                        <td>O</td>
                        <td>O</td>
                        <td>O</td>
                        <td>O</td>
                        <td>O</td>
                        <td>O</td>

                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>