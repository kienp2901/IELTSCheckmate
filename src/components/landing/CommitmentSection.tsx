import { ScaleFade } from "./motion"

export default function CommitmentSection() {
  return (
    <section className="section">
      <div className="container">
        <ScaleFade>
          <div className="commitment">
            <div>
              <div className="kicker">Commitment</div>
              <h2>Cam kết đồng hành đến khi bạn đạt band mục tiêu</h2>
              <p>Chính sách sòng phẳng, minh bạch ngay từ ngày nhập học—không điều khoản ẩn:</p>
              <ul>
                <li>
                  Tham gia tối thiểu <strong>85% buổi học Live</strong> cùng giảng viên.
                </li>
                <li>
                  Hoàn thành tối thiểu <strong>80% bài tập & kiểm tra định kỳ</strong> trên nền tảng ICP.
                </li>
                <li>
                  Được <strong>học bổ sung & duy trì quyền truy cập miễn phí</strong> cho đến khi đạt band cam kết.
                </li>
              </ul>
            </div>
            <a className="btn btn-primary" href="#tu-van">
              Xem chi tiết chính sách cam kết →
            </a>
          </div>
        </ScaleFade>
      </div>
    </section>
  )
}
